<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\StoreCartItemRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = $this->cartForCurrentUser();
        $items = $cart->items()
            ->with('product.category')
            ->whereHas('product', fn ($query) => $query
                ->where('is_active', true)
                ->where('stock', '>', 0))
            ->get();

        $total = $items->sum(
            fn (CartItem $item): float => (float) $item->product->price * $item->quantity,
        );

        return view('cart.index', compact('cart', 'items', 'total'));
    }

    public function store(StoreCartItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $productId = (int) $validated['product_id'];
        $requestedQuantity = (int) $validated['quantity'];

        try {
            DB::transaction(function () use ($request, $productId, $requestedQuantity): void {
                $product = Product::query()
                    ->whereKey($productId)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($requestedQuantity > $product->stock) {
                    throw new RuntimeException('Jumlah produk melebihi stok yang tersedia.');
                }

                $cart = Cart::query()->firstOrCreate([
                    'user_id' => $request->user()->id,
                ]);

                $item = CartItem::query()->firstOrNew([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                ]);
                $newQuantity = (int) $item->quantity + $requestedQuantity;

                if ($newQuantity > $product->stock) {
                    throw new RuntimeException('Jumlah total di keranjang melebihi stok yang tersedia.');
                }

                $item->quantity = $newQuantity;
                $item->save();
            });
        } catch (RuntimeException $exception) {
            return back()->withErrors(['quantity' => $exception->getMessage()]);
        }

        return redirect()->route('cart.index')
            ->with('status', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(UpdateCartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $this->cartForCurrentUser();

        if ($cartItem->cart_id !== $cart->id) {
            abort(404);
        }

        $quantity = (int) $request->validated()['quantity'];

        try {
            DB::transaction(function () use ($cartItem, $quantity): void {
                $cartItem->loadMissing('product');

                $product = Product::query()
                    ->whereKey($cartItem->product_id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($quantity > $product->stock) {
                    throw new RuntimeException('Jumlah produk melebihi stok yang tersedia.');
                }

                $cartItem->update(['quantity' => $quantity]);
            });
        } catch (RuntimeException $exception) {
            return back()->withErrors(['quantity' => $exception->getMessage()]);
        }

        return back()->with('status', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $cart = $this->cartForCurrentUser();

        if ($cartItem->cart_id !== $cart->id) {
            abort(404);
        }

        $cartItem->delete();

        return back()->with('status', 'Produk berhasil dihapus dari keranjang.');
    }

    private function cartForCurrentUser(): Cart
    {
        return Cart::query()->firstOrCreate([
            'user_id' => request()->user()->id,
        ]);
    }
}

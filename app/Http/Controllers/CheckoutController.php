<?php

namespace App\Http\Controllers;

use App\Http\Requests\Checkout\StoreCheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $cart = Cart::query()
            ->with(['items.product.category'])
            ->where('user_id', request()->user()->id)
            ->first();

        $items = $cart?->items
            ->filter(fn ($item): bool => $item->product !== null
                && $item->product->is_active
                && $item->product->stock >= $item->quantity)
            ->values() ?? collect();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Keranjang tidak memiliki produk yang dapat dijalankan untuk checkout.']);
        }

        $total = $items->sum(
            fn ($item): float => (float) $item->product->price * $item->quantity,
        );

        return view('checkout.index', compact('cart', 'items', 'total'));
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $order = DB::transaction(function () use ($request, $validated): Order {
                $cart = Cart::query()
                    ->where('user_id', $request->user()->id)
                    ->lockForUpdate()
                    ->first();

                if ($cart === null) {
                    throw new RuntimeException('Keranjang Anda kosong.');
                }

                $cartItems = $cart->items()
                    ->with('product')
                    ->lockForUpdate()
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new RuntimeException('Keranjang Anda kosong.');
                }

                $total = 0.0;

                foreach ($cartItems as $cartItem) {
                    $product = Product::query()
                        ->whereKey($cartItem->product_id)
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->first();

                    if ($product === null) {
                        throw new RuntimeException('Salah satu produk tidak lagi tersedia.');
                    }

                    if ($cartItem->quantity > $product->stock) {
                        throw new RuntimeException(
                            'Stok '.$product->name.' tidak cukup untuk jumlah '.$cartItem->quantity.'.',
                        );
                    }

                    $total += (float) $product->price * $cartItem->quantity;
                }

                $order = Order::query()->create([
                    'user_id' => $request->user()->id,
                    'order_number' => $this->generateUniqueOrderNumber(),
                    'recipient_name' => trim($validated['recipient_name']),
                    'phone' => trim($validated['phone']),
                    'shipping_address' => trim($validated['shipping_address']),
                    'notes' => isset($validated['notes']) ? trim($validated['notes']) : null,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'pending',
                    'status' => 'pending',
                    'total_amount' => $total,
                ]);

                foreach ($cartItems as $cartItem) {
                    $product = Product::query()
                        ->whereKey($cartItem->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $lineTotal = (float) $product->price * $cartItem->quantity;

                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $cartItem->quantity,
                        'unit_price' => $product->price,
                        'line_total' => $lineTotal,
                    ]);

                    $product->decrement('stock', $cartItem->quantity);
                    $product->increment('sold_count', $cartItem->quantity);
                }

                $cart->items()->delete();

                return $order;
            });
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors(['cart' => $exception->getMessage()]);
        }

        return redirect()->route('checkout.success', ['order' => $order->id]);
    }

    public function success(Order $order): View
    {
        abort_unless((int) $order->user_id === (int) request()->user()->id, 404);

        $order->load(['items']);

        return view('checkout.success', compact('order'));
    }

    private function generateUniqueOrderNumber(): string
    {
        do {
            $orderNumber = 'PS-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Order::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}

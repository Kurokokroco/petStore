<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_access_checkout(): void
    {
        $this->get(route('checkout.index'))
            ->assertRedirect(route('login'));
        $this->post(route('checkout.store'), [])
            ->assertRedirect(route('login'));
    }

    public function test_checkout_creates_order_items_reduces_stock_and_clears_cart(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Makanan Anjing',
            'price' => 185000,
            'stock' => 10,
            'sold_count' => 2,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $response = $this->actingAs($user)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Pawrent PetStore',
                'phone' => '081234567890',
                'shipping_address' => 'Jl. Sahabat Hewan No. 10, Kota Bandung',
                'notes' => 'Letakkan di depan pintu',
                'payment_method' => 'bank_transfer',
            ]);

        $order = Order::query()->where('user_id', $user->id)->firstOrFail();

        $response->assertRedirect(route('checkout.success', ['order' => $order->id]));
        $this->assertSame('pending', $order->status);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('Pawrent PetStore', $order->recipient_name);
        $this->assertSame('555000.00', $order->total_amount);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Makanan Anjing',
            'quantity' => 3,
            'unit_price' => '185000.00',
            'line_total' => '555000.00',
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 7,
            'sold_count' => 5,
        ]);
        $this->assertDatabaseMissing('cart_items', ['cart_id' => $cart->id]);
    }

    public function test_checkout_rejects_empty_cart(): void
    {
        $user = User::factory()->create();
        Cart::query()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Pawrent PetStore',
                'phone' => '081234567890',
                'shipping_address' => 'Jl. Sahabat Hewan No. 10, Kota Bandung',
                'payment_method' => 'cod',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'cart' => 'Keranjang Anda kosong.',
            ]);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_rejects_quantity_above_current_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'stock' => 2,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Pawrent PetStore',
                'phone' => '081234567890',
                'shipping_address' => 'Jl. Sahabat Hewan No. 10, Kota Bandung',
                'payment_method' => 'cod',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'quantity' => 3,
        ]);
    }

    public function test_checkout_validates_recipient_address_phone_and_payment_method(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create();
        $cart = Cart::query()->create(['user_id' => $user->id]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'recipient_name' => 'A',
                'phone' => 'abcdef',
                'shipping_address' => 'short',
                'payment_method' => 'crypto',
            ])
            ->assertSessionHasErrors([
                'recipient_name',
                'phone',
                'shipping_address',
                'payment_method',
            ]);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_success_page_is_only_visible_to_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $order = Order::query()->create([
            'user_id' => $owner->id,
            'order_number' => 'PS-TEST-OWNER',
            'recipient_name' => 'Pemilik Pesanan',
            'phone' => '081234567890',
            'shipping_address' => 'Jl. Contoh Alamat Lengkap',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'total_amount' => 100000,
        ]);

        $this->actingAs($owner)
            ->get(route('checkout.success', ['order' => $order->id]))
            ->assertOk()
            ->assertSeeText('Pemilik Pesanan')
            ->assertSeeText('PS-TEST-OWNER');

        $this->actingAs($otherUser)
            ->get(route('checkout.success', ['order' => $order->id]))
            ->assertNotFound();
    }
}

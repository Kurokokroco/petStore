<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_view_or_modify_cart(): void
    {
        $this->get(route('cart.index'))
            ->assertRedirect(route('login'));
        $this->post(route('cart.items.store'), [])
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_add_product_and_create_cart(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Makanan Kucing',
            'price' => 79000,
            'stock' => 10,
        ]);

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status', 'Produk berhasil ditambahkan ke keranjang.');

        $cart = Cart::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_adding_existing_product_merges_quantity(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'stock' => 8,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);
    }

    public function test_add_rejects_quantity_above_available_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'stock' => 3,
        ]);

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 4,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'quantity' => 'Jumlah produk melebihi stok yang tersedia.',
            ]);
        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }

    public function test_add_rejects_total_quantity_above_available_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'stock' => 5,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ]);

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'quantity' => 'Jumlah total di keranjang melebihi stok yang tersedia.',
            ]);
        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ]);
    }

    public function test_user_can_update_and_remove_own_cart_item(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'stock' => 10,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        $item = CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->patch(route('cart.items.update', ['cartItem' => $item]), [
                'quantity' => 6,
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Jumlah produk berhasil diperbarui.');
        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'quantity' => 6,
        ]);

        $this->actingAs($user)
            ->delete(route('cart.items.destroy', ['cartItem' => $item]))
            ->assertRedirect()
            ->assertSessionHas('status', 'Produk berhasil dihapus dari keranjang.');
        $this->assertModelMissing($item);
    }

    public function test_update_rejects_quantity_above_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'stock' => 3,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        $item = CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->patch(route('cart.items.update', ['cartItem' => $item]), [
                'quantity' => 4,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'quantity' => 'Jumlah produk melebihi stok yang tersedia.',
            ]);
        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'quantity' => 1,
        ]);
    }

    public function test_user_cannot_update_or_delete_another_users_cart_item(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create();
        $cart = Cart::query()->create(['user_id' => $owner->id]);
        $item = CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($otherUser)
            ->patch(route('cart.items.update', ['cartItem' => $item]), [
                'quantity' => 3,
            ])
            ->assertNotFound();
        $this->actingAs($otherUser)
            ->delete(route('cart.items.destroy', ['cartItem' => $item]))
            ->assertNotFound();
    }

    public function test_cart_page_calculates_subtotals_and_total_from_database_prices(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $firstProduct = Product::factory()->for($category)->create([
            'price' => 25000,
            'stock' => 10,
        ]);
        $secondProduct = Product::factory()->for($category)->create([
            'price' => 40000,
            'stock' => 10,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $firstProduct->id,
            'quantity' => 2,
        ]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $secondProduct->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Rp90.000')
            ->assertViewHas('total', fn (float $total): bool => $total === 90000.0);
    }
}

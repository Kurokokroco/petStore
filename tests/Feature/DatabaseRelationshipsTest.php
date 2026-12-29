<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DatabaseRelationshipsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_products_belong_to_categories_and_cast_catalog_attributes(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 54999,
            'is_active' => true,
        ]);

        $this->assertSame($category->id, $product->category->id);
        $this->assertSame('54999.00', $product->price);
        $this->assertSame(true, $product->is_active);
        $this->assertSame($product->id, $category->products->sole()->id);
    }

    public function test_users_have_one_cart_and_many_orders(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create();
        $cart = Cart::query()->create(['user_id' => $user->id]);
        $cartItem = CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
        $order = Order::query()->create([
            'user_id' => $user->id,
            'order_number' => 'PS-TEST-0001',
            'recipient_name' => 'PetStore Customer',
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Contoh No. 1',
            'payment_method' => 'bank_transfer',
            'total_amount' => 100000,
        ]);

        $this->assertSame($cart->id, $user->cart->id);
        $this->assertSame($product->id, $cartItem->product->id);
        $this->assertSame($order->id, $user->orders->sole()->id);
    }

    public function test_database_seeder_can_run_more_than_once_without_duplicates(): void
    {
        $seeder = app(DatabaseSeeder::class);

        $seeder->run();
        $seeder->run();

        $this->assertSame(5, Category::query()->count());
        $this->assertSame(7, Product::query()->count());
    }

    public function test_order_item_keeps_purchase_snapshot_after_product_is_deleted(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Makanan Kucing',
            'price' => 65000,
        ]);
        $order = Order::query()->create([
            'user_id' => $user->id,
            'order_number' => 'PS-TEST-0002',
            'recipient_name' => 'PetStore Customer',
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Contoh No. 1',
            'payment_method' => 'bank_transfer',
            'total_amount' => 65000,
        ]);
        $orderItem = OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => $product->price,
            'line_total' => $product->price,
        ]);

        $product->delete();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseHas('order_items', [
            'id' => $orderItem->id,
            'product_id' => null,
            'product_name' => 'Makanan Kucing',
            'unit_price' => '65000.00',
        ]);
    }
}

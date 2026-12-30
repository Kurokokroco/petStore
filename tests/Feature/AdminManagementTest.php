<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_create_update_and_delete_category(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Aksesoris Anjing',
                'slug' => 'aksesoris-anjing',
                'description' => 'Kebutuhan aksesoris untuk anjing.',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $category = Category::query()->where('slug', 'aksesoris-anjing')->firstOrFail();
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Aksesoris Anjing',
            'is_active' => 1,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.categories.update', ['category' => $category]), [
                'name' => 'Aksesoris Hewan',
                'slug' => 'aksesoris-hewan',
                'description' => 'Aksesoris untuk semua hewan.',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'slug' => 'aksesoris-hewan',
            'name' => 'Aksesoris Hewan',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', ['category' => $category]))
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->assertModelMissing($category);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        Product::factory()->for($category)->create();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', ['category' => $category]))
            ->assertRedirect()
            ->assertSessionHasErrors(['category']);
        $this->assertModelExists($category);
    }

    public function test_admin_can_create_update_and_delete_product(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Produk Admin',
                'slug' => 'produk-admin',
                'description' => 'Produk yang dibuat oleh admin.',
                'price' => 75000,
                'stock' => 20,
                'is_active' => 1,
                'is_featured' => 1,
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status');

        $product = Product::query()->where('slug', 'produk-admin')->firstOrFail();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produk Admin',
            'stock' => 20,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.products.update', ['product' => $product]), [
                'category_id' => $category->id,
                'name' => 'Produk Admin Diperbarui',
                'slug' => 'produk-admin-diperbarui',
                'description' => 'Deskripsi yang sudah diperbarui.',
                'price' => 80000,
                'stock' => 15,
                'is_active' => 1,
                'is_featured' => 0,
            ])
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'slug' => 'produk-admin-diperbarui',
            'stock' => 15,
            'is_featured' => 0,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', ['product' => $product]))
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->assertModelMissing($product);
    }

    public function test_admin_can_create_update_and_delete_user_except_current_admin(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'baru@example.com',
                'password' => 'Secure123',
                'password_confirmation' => 'Secure123',
                'is_admin' => 0,
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status');

        $user = User::query()->where('email', 'baru@example.com')->firstOrFail();
        $this->assertFalse($user->is_admin);

        $this->actingAs($admin)
            ->patch(route('admin.users.update', ['user' => $user]), [
                'name' => 'Pengguna Diperbarui',
                'email' => 'diperbarui@example.com',
                'password' => '',
                'password_confirmation' => '',
                'is_admin' => 1,
            ])
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pengguna Diperbarui',
            'email' => 'diperbarui@example.com',
            'is_admin' => 1,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', ['user' => $user]))
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->assertModelMissing($user);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', ['user' => $admin]))
            ->assertRedirect()
            ->assertSessionHasErrors(['user']);
        $this->assertModelExists($admin);
    }

    public function test_admin_can_update_order_status(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create();
        $order = Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => 'PS-ADMIN-STATUS',
            'recipient_name' => 'Penerima',
            'phone' => '081234567890',
            'shipping_address' => 'Alamat lengkap',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'total_amount' => 100000,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', ['order' => $order]), [
                'status' => 'shipped',
                'payment_status' => 'paid',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipped',
            'payment_status' => 'paid',
        ]);
    }
}

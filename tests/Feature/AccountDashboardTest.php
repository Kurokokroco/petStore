<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AccountDashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_access_account_pages(): void
    {
        $this->get(route('account.dashboard'))
            ->assertRedirect(route('login'));
        $this->get(route('account.orders'))
            ->assertRedirect(route('login'));
        $this->get(route('account.profile'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_only_shows_authenticated_users_recent_orders(): void
    {
        $user = User::factory()->create([
            'name' => 'Pawrent Utama',
            'email' => 'utama@example.com',
        ]);
        $otherUser = User::factory()->create();

        Order::query()->create([
            'user_id' => $user->id,
            'order_number' => 'PS-OWN-0001',
            'recipient_name' => $user->name,
            'phone' => '081234567890',
            'shipping_address' => 'Alamat pengguna utama',
            'payment_method' => 'cod',
            'status' => 'completed',
            'payment_status' => 'paid',
            'total_amount' => 125000,
        ]);
        Order::query()->create([
            'user_id' => $otherUser->id,
            'order_number' => 'PS-OTHER-0001',
            'recipient_name' => $otherUser->name,
            'phone' => '081234567891',
            'shipping_address' => 'Alamat pengguna lain',
            'payment_method' => 'cod',
            'status' => 'pending',
            'payment_status' => 'pending',
            'total_amount' => 999000,
        ]);

        $this->actingAs($user)
            ->get(route('account.dashboard'))
            ->assertOk()
            ->assertSeeText('Pawrent Utama')
            ->assertSeeText('PS-OWN-0001')
            ->assertSeeText('Rp125.000')
            ->assertDontSeeText('PS-OTHER-0001')
            ->assertViewHas('orderCount', 1)
            ->assertViewHas('totalSpent', fn ($total): bool => (float) $total === 125000.0);

        $this->actingAs($user)
            ->get(route('account.orders'))
            ->assertOk()
            ->assertSeeText('PS-OWN-0001')
            ->assertDontSeeText('PS-OTHER-0001');
    }

    public function test_order_detail_contains_items_and_is_not_accessible_by_another_user(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Produk Detail Akun',
            'price' => 50000,
        ]);
        $order = Order::query()->create([
            'user_id' => $owner->id,
            'order_number' => 'PS-DETAIL-0001',
            'recipient_name' => 'Pemilik Detail',
            'phone' => '081234567890',
            'shipping_address' => 'Alamat lengkap pemilik',
            'payment_method' => 'e_wallet',
            'status' => 'pending',
            'payment_status' => 'pending',
            'total_amount' => 50000,
        ]);
        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => $product->price,
            'line_total' => $product->price,
        ]);

        $this->actingAs($owner)
            ->get(route('account.orders.show', ['order' => $order]))
            ->assertOk()
            ->assertSeeText('PS-DETAIL-0001')
            ->assertSeeText('Produk Detail Akun')
            ->assertSeeText('Rp50.000')
            ->assertSeeText('e wallet');

        $this->actingAs($otherUser)
            ->get(route('account.orders.show', ['order' => $order]))
            ->assertNotFound();
    }

    public function test_user_can_update_name_and_email_without_changing_admin_status(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->patch(route('account.profile.update'), [
                'name' => 'Nama Baru',
                'email' => 'BARU@EXAMPLE.COM',
                'is_admin' => true,
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertFalse($user->is_admin);
    }

    public function test_profile_rejects_duplicate_email_and_short_name(): void
    {
        $user = User::factory()->create([
            'email' => 'pemilik@example.com',
        ]);
        User::factory()->create(['email' => 'dipakai@example.com']);

        $this->actingAs($user)
            ->patch(route('account.profile.update'), [
                'name' => 'AB',
                'email' => 'dipakai@example.com',
            ])
            ->assertSessionHasErrors(['name', 'email']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'pemilik@example.com',
        ]);
    }
}

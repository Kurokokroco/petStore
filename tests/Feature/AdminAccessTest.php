<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_seeder_creates_one_hashed_admin_account_idempotently(): void
    {
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $admins = User::query()
            ->where('email', 'admin@petstore.test')
            ->where('is_admin', true)
            ->get();

        $this->assertCount(1, $admins);
        $this->assertTrue(Hash::check('Admin123!', $admins->sole()->password));
    }

    public function test_guest_is_redirected_to_login_when_opening_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_receives_403_when_opening_admin(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_open_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Admin')
            ->assertSeeText('Produk')
            ->assertSeeText('Pendapatan selesai');
    }
}

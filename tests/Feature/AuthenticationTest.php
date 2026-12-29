<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSeeText('Buat akun PetStore');

        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Masuk ke PetStore');
    }

    public function test_guest_can_register_with_hashed_password(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Pawrent PetStore',
            'email' => 'PAWRENT@EXAMPLE.COM',
            'password' => 'Secure123',
            'password_confirmation' => 'Secure123',
        ]);

        $user = User::query()->where('email', 'pawrent@example.com')->firstOrFail();

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('Pawrent PetStore', $user->name);
        $this->assertNotSame('Secure123', $user->password);
        $this->assertTrue(Hash::check('Secure123', $user->password));
        $this->assertFalse($user->is_admin);
    }

    public function test_registration_rejects_duplicate_email_and_weak_password(): void
    {
        User::factory()->create(['email' => 'already@example.com']);

        $this->post(route('register'), [
            'name' => 'Nama Pengguna',
            'email' => 'already@example.com',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_registered_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'pawrent@example.com',
            'password' => 'Secure123',
        ]);

        $login = $this->post(route('login'), [
            'email' => 'PAWRENT@EXAMPLE.COM',
            'password' => 'Secure123',
        ]);

        $login->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'pawrent@example.com',
            'password' => 'Secure123',
        ]);

        $this->post(route('login'), [
            'email' => 'pawrent@example.com',
            'password' => 'WrongPassword123',
        ])
            ->assertSessionHasErrors(['email'])
            ->assertSessionHasInput('email', 'pawrent@example.com');
        $this->assertGuest();
    }

    public function test_authenticated_user_cannot_view_guest_auth_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('home'));
        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('home'));
    }

    public function test_logout_requires_authentication(): void
    {
        $this->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }
}

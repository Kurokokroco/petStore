<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@petstore.test'],
            [
                'name' => 'PetStore Administrator',
                'password' => 'Admin123!',
                'email_verified_at' => now(),
                'is_admin' => true,
            ],
        );
    }
}

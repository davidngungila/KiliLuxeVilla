<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@kililuxevilla.com');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Kili Luxe Admin'),
                'password' => env('ADMIN_PASSWORD', 'password'),
                'is_admin' => true,
                'role' => 'owner',
                'position' => 'Owner',
                'active' => true,
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info("Admin account ready: {$email}");
    }
}

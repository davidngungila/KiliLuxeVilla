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

        /* Staff accounts — one per role so access control can be demonstrated. */
        $password = env('STAFF_PASSWORD', 'password');

        $staff = [
            ['email' => 'info@kililuxevilla.com', 'name' => 'Villa Info', 'role' => 'manager', 'position' => 'Manager'],
            ['email' => 'reception@kililuxevilla.com', 'name' => 'Front Desk', 'role' => 'receptionist', 'position' => 'Receptionist'],
            ['email' => 'accountant@kililuxevilla.com', 'name' => 'Villa Accountant', 'role' => 'accountant', 'position' => 'Accountant'],
            ['email' => 'housekeeping@kililuxevilla.com', 'name' => 'Housekeeping Team', 'role' => 'housekeeping', 'position' => 'Housekeeping'],
            ['email' => 'maintenance@kililuxevilla.com', 'name' => 'Maintenance Team', 'role' => 'maintenance', 'position' => 'Maintenance'],
        ];

        foreach ($staff as $member) {
            User::updateOrCreate(
                ['email' => $member['email']],
                [
                    'name' => $member['name'],
                    'password' => $password,
                    'is_admin' => false,
                    'role' => $member['role'],
                    'position' => $member['position'],
                    'active' => true,
                    'email_verified_at' => now(),
                ],
            );
        }

        $this->command?->info('Staff accounts ready: '.count($staff)." (password: {$password})");
    }
}

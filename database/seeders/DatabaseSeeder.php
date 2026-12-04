<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $admin->syncRoles('admin');

        $manager = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Morgan Manager',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $manager->syncRoles('admin');

        $staff = User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Sam Staff',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $staff->syncRoles('user');

        $this->call(DemoDataSeeder::class);
    }
}

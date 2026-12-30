<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@pratest.test',
                'phone' => '081234567890',
                'password' => '12345678',
                'role' => UserRole::Admin,
                'gender' => Gender::Male,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['username' => 'staff'],
            [
                'name' => 'Staff Gudang',
                'email' => 'staff@pratest.test',
                'phone' => '081234567891',
                'password' => '12345678',
                'role' => UserRole::Staff,
                'gender' => Gender::Female,
                'email_verified_at' => now(),
            ]
        );
    }
}

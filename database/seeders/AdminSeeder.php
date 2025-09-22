<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'email_verified_at' => now(),
                'password' => 'admin123',
                'visible_password' => 'admin123',
                'role' => 'ADMIN',
                'mobile' => '9999999999',
                'balance' => 10000.00,
            ]
        );

        // 2. Operator User
        $operator = User::updateOrCreate(
            ['email' => 'operator@gmail.com'],
            [
                'name' => 'Operator',
                'email_verified_at' => now(),
                'password' => 'operator123',
                'visible_password' => 'operator123',
                'role' => 'OPERATOR',
                'mobile' => '8888888888',
                'balance' => 5000.00,
            ]
        );

        // 3. Mobile_Email Operator - Vishal
        $vishal = User::updateOrCreate(
            ['email' => 'vishal@gmail.com'],
            [
                'name' => 'Vishal',
                'email_verified_at' => now(),
                'password' => 'vishal123',
                'visible_password' => 'vishal123',
                'role' => 'MOBILE_EMAIL',    
                'mobile' => '7777777777',
                'balance' => 3000.00,
            ]
        );

        // 4. Mobile_Email Operator - Indal
        $indal = User::updateOrCreate(
            ['email' => 'indal@gmail.com'],
            [
                'name' => 'Indal',
                'email_verified_at' => now(),
                'password' => 'indal123',
                'visible_password' => 'indal123',
                'role' => 'MOBILE_EMAIL',
                'mobile' => '6666666666',
                'balance' => 3000.00,
            ]
        );

        // Create user details for all users
        $this->createUserDetails($admin);
        $this->createUserDetails($operator);
        $this->createUserDetails($vishal);
        $this->createUserDetails($indal);
    }

    private function createUserDetails($user)
    {
        $user->userDetails()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'state' => 'Delhi',
                'city' => 'New Delhi',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 123,
            'role' => 'admin',
        ]);

        // Guest User
        User::create([
            'name' => 'Guest User',
            'email' => 'guest@example.com',
            'password' => 123,
            'role' => 'guest',
        ]);
    }
}
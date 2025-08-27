<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Guest User',
                'email' => 'guest@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'guest',
                'image' => 'users/guest.jpg',
                'phone_number' => '9812345678',
                'bio' => 'Just a regular guest user exploring listings.',
                'status' => true,
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Host User',
                'email' => 'host@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'host',
                'image' => 'users/host.jpg',
                'phone_number' => '9800000000',
                'bio' => 'Host with multiple cozy apartments and cabins.',
                'status' => true,
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Inactive Guest',
                'email' => 'inactive@example.com',
                'email_verified_at' => null,
                'password' => Hash::make('password123'),
                'role' => 'guest',
                'image' => null,
                'phone_number' => null,
                'bio' => 'This account is inactive for testing.',
                'status' => false,
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        User::insert($users);
    }
}

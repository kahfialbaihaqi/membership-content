<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ADMIN
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'membership_type' => 'C',
        ]);

        // MEMBER A
        User::create([
            'name' => 'User A',
            'email' => 'usera@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'membership_type' => 'A',
        ]);

        // MEMBER B
        User::create([
            'name' => 'User B',
            'email' => 'userb@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'membership_type' => 'B',
        ]);

        // MEMBER C
        User::create([
            'name' => 'User C',
            'email' => 'userc@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'membership_type' => 'C',
        ]);
    }
}

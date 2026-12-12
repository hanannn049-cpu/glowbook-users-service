<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@glowbook.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('GlowBook123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'nora@glowbook.test'],
            [
                'name' => 'Nora Ahmed',
                'password' => Hash::make('GlowBook123'),
                'role' => 'beautician',
                'is_active' => true,
            ]
        );
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'), // Gantilah dengan password yang lebih aman
        ]);

        User::create([
            'name' => 'Erik',
            'email' => 'erik@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}

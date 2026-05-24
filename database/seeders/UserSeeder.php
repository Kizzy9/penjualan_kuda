<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Kuda',
            'email' => 'admin@kuda.com', // Ini akan kita pakai sebagai username
            'password' => Hash::make('password123') // Ini passwordnya
        ]);
    }
}
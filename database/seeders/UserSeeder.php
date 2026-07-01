<?php

namespace Database\Seeders;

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
        // Membuat akun admin perdana untuk login UAS
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'), // Password di-encrypt otomatis demi keamanan
        ]);
    }
}

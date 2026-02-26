<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus user test bawaan dan buat akun admin default

        User::query()
            ->where('email', 'test@example.com')
            ->orWhere('email', 'admin@gmail.com')
            ->delete();

        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@gmail.com',
            'password' => '1',
            'role' => 'admin',
        ]);
    }
}

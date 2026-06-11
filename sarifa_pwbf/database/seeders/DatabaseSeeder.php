<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ==========================================
        // 1. DAFTAR USER DENGAN ROLE: ADMIN
        // ==========================================
        
        // Admin Default
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'nickname' => 'Admin',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Tambahan: Admin Utama (Cadangan buat login Panel Admin)
        User::firstOrCreate(
            ['email' => 'admin.utama@example.com'],
            [
                'name' => 'Administrator Utama',
                'nickname' => 'SuperAdmin',
                'phone' => '081222333444',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );


        // ==========================================
        // 2. DAFTAR USER DENGAN ROLE: USER
        // ==========================================
        
        // Test User Default
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'nickname' => 'Tester',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Tambahan: Akun Syava Bintang (Role User biasa untuk Dashboard Kustom)
        User::firstOrCreate(
            ['email' => 'syava@bot.com'], // Disesuaikan dengan email di screen sebelumnya
            [
                'name' => 'syava bintang',
                'nickname' => 'syava',
                'phone' => '083165077848',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}
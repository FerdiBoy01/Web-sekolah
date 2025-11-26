<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.sch.id',
            'password' => Hash::make('password123'), // Ganti password nanti
            'role' => 'admin',
        ]);

        // Buat Data Pengaturan Awal (Settings)
        \App\Models\Setting::insert([
            ['key' => 'school_name', 'value' => 'SMK Negeri 1 Koding', 'type' => 'text'],
            ['key' => 'school_phone', 'value' => '081234567890', 'type' => 'text'],
            ['key' => 'school_email', 'value' => 'info@sekolah.sch.id', 'type' => 'text'],
            ['key' => 'school_address', 'value' => 'Jl. Pendidikan No. 1, Jakarta', 'type' => 'textarea'],
            ['key' => 'school_description', 'value' => 'Sekolah unggulan berbasis teknologi.', 'type' => 'textarea'],
            ['key' => 'facebook', 'value' => 'https://facebook.com', 'type' => 'text'],
            ['key' => 'instagram', 'value' => 'https://instagram.com', 'type' => 'text'],
            ['key' => 'youtube', 'value' => 'https://youtube.com', 'type' => 'text'],
        ]);
    }
}

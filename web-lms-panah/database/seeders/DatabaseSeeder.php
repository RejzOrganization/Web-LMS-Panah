<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Siswa SMK Panah',
            'email' => 'murid@gmail.com',
            'password' => bcrypt('password123'), // Jangan lupa di-encrypt
            'role' => 'murid',
            'level' => 'SMK',
        ]);

        \App\Models\User::create([
            'name' => 'Ibu Guru Panah',
            'email' => 'guru@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'guru',
            'level' => 'None',
        ]);
    }
}

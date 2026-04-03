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
            'name' => 'Atlet Panah',
            'email' => 'atlet@gmail.com',
            'password' => bcrypt('password123'), // Jangan lupa di-encrypt
            'role' => 'atlet',
            'level' => 'Pemula',
        ]);

        \App\Models\User::create([
            'name' => 'Pelatih Panah',
            'email' => 'pelatih@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'pelatih',
            'level' => 'None',
        ]);

        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'super_admin',
            'level' => 'None',
        ]);

        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'level' => 'None',
        ]);
    }
}

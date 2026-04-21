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
            'password' => bcrypt('@AtletKeren123_'), // Jangan lupa di-encrypt
            'role' => 'atlet',
            'level' => 'Pemula',
        ]);

        \App\Models\User::create([
            'name' => 'Pelatih Panah',
            'email' => 'pelatih@gmail.com',
            'password' => bcrypt('@PelatihKeren123_'),
            'role' => 'pelatih',
            'level' => 'None',
        ]);

        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('@SuperAdminKeren123_'),
            'role' => 'super_admin',
            'level' => 'None',
        ]);

        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('@AdminKeren123_'),
            'role' => 'admin',
            'level' => 'None',
        ]);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Data Dasar
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable(); // Untuk Pelatih
            $table->string('nisn')->nullable()->unique(); // Untuk Atlet
            $table->timestamp('email_verified_at')->nullable();
            
            // Konfigurasi LMS
            $table->enum('role', ['super_admin', 'admin', 'pelatih', 'atlet'])->default('atlet');
            $table->enum('level', ['Pemula', 'Menengah', 'Mahir', 'None'])->default('None');
            $table->boolean('is_approved')->default(false);
            
            // Data Fisik Atlet
            $table->integer('tinggi_badan')->nullable();
            $table->integer('berat_badan')->nullable();
            
            // Berkas Wajib & Umum
            $table->string('file_foto_3x4_atlet')->nullable();
            $table->string('file_foto_3x4_pelatih')->nullable();
            $table->string('file_kk_atlet')->nullable();
            $table->string('file_kk_pelatih')->nullable();
            
            // Berkas Atlet
            $table->string('file_kartu_pelajar')->nullable();
            $table->string('file_sertifikat_kejuaraan')->nullable(); // Tidak wajib
            $table->string('file_foto_kejuaraan')->nullable(); // Tidak wajib
            
            // Berkas Pelatih
            $table->string('file_ktp')->nullable();
            $table->string('file_sertifikat_pelatih')->nullable();
            $table->string('file_daftar_prestasi')->nullable(); // Tidak wajib
            
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
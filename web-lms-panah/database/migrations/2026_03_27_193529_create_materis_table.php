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
        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('video_url')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('pdf_path')->nullable();
            $table->integer('minggu_ke'); 
            $table->enum('level_target', ['Pemula', 'Menengah', 'Mahir']); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};

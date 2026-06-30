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
        Schema::create('mobile_apps', function (Blueprint $table) {
            $table->id(); // ID Aplikasi bawaan Laravel
            $table->string('gambar'); // Gambar
            $table->string('nama_aplikasi'); // Nama Aplikasi
            $table->string('developer'); // Developer
            $table->string('versi'); // Versi
            $table->text('deskripsi'); // Deskripsi
            $table->timestamps(); // create_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobile_apps');
    }
};
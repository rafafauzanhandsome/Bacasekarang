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
        Schema::create('bukus', function (Blueprint $table) {
        $table->id();
        $table->string('nomor')->unique();
        $table->string('nama_buku');
        $table->string('kategori');
        $table->integer('jumlah_buku')->default(0);
        $table->text('deskripsi_buku')->nullable();
        $table->string('gambar_buku')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};

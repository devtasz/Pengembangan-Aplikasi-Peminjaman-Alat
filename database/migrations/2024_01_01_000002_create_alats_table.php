<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id('id_alat');
            $table->foreignId('id_kategori')->constrained('kategoris', 'id_kategori')->onDelete('restrict');
            $table->string('nama_alat');
            $table->text('deskripsi')->nullable();
            $table->integer('stok')->default(0);
            $table->string('lokasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};

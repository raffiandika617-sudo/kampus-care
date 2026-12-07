<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gedung_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('lantai');
            $table->string('nama');
            $table->enum('kategori', ['AC', 'Listrik', 'Toilet', 'Kursi/Meja', 'Pintu/Jendela', 'Lainnya']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};

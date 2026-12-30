<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Permintaan dari pengguna setelah melihat RAB
        Schema::create('penawaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_member')->constrained('member')->cascadeOnDelete();
            $table->string('layanan', 50);
            $table->string('provinsi', 5);
            $table->unsignedInteger('luas_tanah')->nullable();
            $table->unsignedTinyInteger('lantai')->nullable();
            $table->string('konsep', 50)->nullable();
            $table->unsignedBigInteger('estimasi')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->index(['layanan', 'provinsi']);
        });

        // Balasan mitra untuk sebuah permintaan
        Schema::create('tawaran_mitra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_penawaran')->constrained('penawaran')->cascadeOnDelete();
            $table->foreignId('id_mitra')->constrained('mitra')->cascadeOnDelete();
            $table->unsignedBigInteger('harga');
            $table->text('pesan');
            $table->boolean('dipilih')->default(false);
            $table->timestamps();
            $table->unique(['id_penawaran', 'id_mitra']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tawaran_mitra');
        Schema::dropIfExists('penawaran');
    }
};

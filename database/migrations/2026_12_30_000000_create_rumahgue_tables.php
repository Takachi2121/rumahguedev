<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Akun pengguna dan mitra (dipakai App\Models\User)
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('telepon', 30)->default('0');
            $table->text('alamat')->nullable();
            $table->boolean('is_mitra')->default(false);
            $table->string('katasandi');
            $table->unsignedBigInteger('saldo')->default(0);
            $table->boolean('active')->default(true);
            $table->string('fb_id')->nullable();
            $table->string('g_id')->nullable()->index();
            $table->boolean('id_verify')->default(false);
            $table->rememberToken();
        });

        Schema::create('mitra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_member')->constrained('member')->cascadeOnDelete();
            $table->string('nama_usaha');
            $table->text('desk_usaha');
            $table->string('logo_url')->nullable();
            $table->string('telepon', 30);
            $table->string('email');
            $table->text('jangkauan_provinsi');
            $table->string('lok_provinsi');
            $table->string('lok_kab');
            $table->string('lok_kec');
            $table->text('lok_lengkap')->nullable();
            $table->text('desk_layanan');
        });

        Schema::create('verify', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('member')->cascadeOnDelete();
            $table->string('token');
            $table->date('create_at');
        });

        // Harga dan rasio kebutuhan material per m2 bangunan
        Schema::create('material', function (Blueprint $table) {
            $table->id();
            $table->string('kategori', 50);
            $table->string('item', 50);
            $table->string('nama');
            $table->double('rasio');
            $table->unsignedInteger('harga');
            $table->index(['kategori', 'item']);
        });

        // Pembagian luas ruang (m2) untuk tiap luas bangunan
        Schema::create('recomend_ruang', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('type');
            $table->double('luas_optimal')->unique();
            foreach (['teras', 'r_tamu', 'r_keluarga', 'k_tidur_utama', 'k_tidur', 'dapur', 'r_cuci', 'k_mandi', 'tangga', 'balkon'] as $ruang) {
                $table->double($ruang)->default(0);
            }
        });
    }

    public function down(): void
    {
        foreach (['recomend_ruang', 'material', 'verify', 'mitra', 'member'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel-tabel inti sistem jika belum ada di database.
     */
    public function up(): void
    {
        if (!Schema::hasTable('pengguna')) {
            Schema::create('pengguna', function (Blueprint $table) {
                $table->increments('idPengguna');
                $table->string('politala_id', 50)->nullable();
                $table->string('nama', 255);
                $table->string('email', 255)->unique();
                $table->enum('role', ['admin', 'dosen', 'koordinator']);
                $table->string('password', 255);
            });
        }

        if (!Schema::hasTable('aspek_asesmen')) {
            Schema::create('aspek_asesmen', function (Blueprint $table) {
                $table->increments('id_aspek');
                $table->string('nama_aspek', 255);
                $table->decimal('bobot_default', 10, 2);
                $table->string('tipe_aspek', 255);
            });
        }

        if (!Schema::hasTable('minat')) {
            Schema::create('minat', function (Blueprint $table) {
                $table->increments('id_Minat');
                $table->string('nama', 255);
                $table->text('deskripsi')->nullable();
            });
        }

        if (!Schema::hasTable('skill')) {
            Schema::create('skill', function (Blueprint $table) {
                $table->increments('id_skill');
                $table->integer('id_minat')->nullable();
                $table->string('nama', 255);

                $table->foreign('id_minat', 'skill_ibfk_minat')
                    ->references('id_Minat')->on('minat')
                    ->onDelete('set null');
            });
        }

        if (!Schema::hasTable('minat_skill')) {
            Schema::create('minat_skill', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('id_minat');
                $table->integer('id_skill');
                $table->unique(['id_minat', 'id_skill'], 'minat_skill_id_minat_id_skill_unique');
            });
        }

        if (!Schema::hasTable('mahasiswa')) {
            Schema::create('mahasiswa', function (Blueprint $table) {
                $table->increments('id_Mahasiswa');
                $table->string('nim', 50)->unique();
                $table->string('nama', 255);
                $table->string('email', 255)->unique();
                $table->integer('idPengguna')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lomba')) {
            Schema::create('lomba', function (Blueprint $table) {
                $table->increments('id_lomba');
                $table->string('nama', 255);
                $table->integer('id_minat')->nullable();
                $table->string('tingkat', 255);
                $table->text('deskripsi');
                $table->string('penyelenggara', 255);
                $table->integer('kuota_peserta');
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai');
                $table->string('jenis_lomba', 255);
            });
        }

        if (!Schema::hasTable('asesmen')) {
            Schema::create('asesmen', function (Blueprint $table) {
                $table->increments('id_asesmen');
                $table->integer('id_mahasiswa');
                $table->integer('id_aspek')->nullable();
                $table->date('tgl_mulai');
                $table->date('tgl_selesai');
                $table->text('hasil')->nullable();
            });
        }

        if (!Schema::hasTable('rekomendasi')) {
            Schema::create('rekomendasi', function (Blueprint $table) {
                $table->increments('id_rekomendasi');
                $table->integer('id_mahasiswa');
                $table->integer('id_lomba');
                $table->integer('id_minat')->nullable();
                $table->integer('id_skill')->nullable();
                $table->integer('idPengguna')->nullable();
                $table->decimal('skor', 8, 2)->nullable();
                $table->string('status', 50)->nullable();
                $table->text('catatan')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi');
        Schema::dropIfExists('asesmen');
        Schema::dropIfExists('lomba');
        Schema::dropIfExists('mahasiswa');
        Schema::dropIfExists('minat_skill');
        Schema::dropIfExists('skill');
        Schema::dropIfExists('minat');
        Schema::dropIfExists('aspek_asesmen');
        Schema::dropIfExists('pengguna');
    }
};

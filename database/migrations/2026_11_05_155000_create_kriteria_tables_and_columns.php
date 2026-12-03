<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom skor di tabel minat jika belum ada
        if (Schema::hasTable('minat') && !Schema::hasColumn('minat', 'skor')) {
            Schema::table('minat', function (Blueprint $table) {
                $table->integer('skor')->default(1)->after('nama');
            });
        }

        // 2. Tambah kolom skor di tabel skill jika belum ada
        if (Schema::hasTable('skill') && !Schema::hasColumn('skill', 'skor')) {
            Schema::table('skill', function (Blueprint $table) {
                $table->integer('skor')->default(1)->after('nama');
            });
        }

        // 3. Buat tabel peluang jika belum ada
        if (!Schema::hasTable('peluang')) {
            Schema::create('peluang', function (Blueprint $table) {
                $table->id('id_peluang');
                $table->string('nama');
                $table->integer('skor')->default(1);
                $table->timestamps();
            });

            // Seed data peluang awal
            $defaultPeluang = [
                ['nama' => 'Lomba & Hackathon (GEMASTIK, KMIPN, PORSENI, PKM, MTQ, ITC)', 'skor' => 5],
                ['nama' => 'PILMAPRES (Mahasiswa Berprestasi Nasional)', 'skor' => 5],
                ['nama' => 'Beasiswa Dalam & Luar Negeri', 'skor' => 4],
                ['nama' => 'Magang/MSIB/Program Industri', 'skor' => 4],
                ['nama' => 'Bootcamp/Pelatihan Sertifikasi Industri', 'skor' => 3],
                ['nama' => 'Pendanaan Usaha, Startup & HIPMI (P2MW/KMI/Expo/PKM/PIM/HTI PT)', 'skor' => 3],
                ['nama' => 'Pemuda Pelopor & Ajang Kependudukan (Dispora Tala/Kalsel/Kemendikbud)', 'skor' => 2],
                ['nama' => 'Nanang Galuh/Duta Wisata (Pariwisata & Kalsel) & Duta Kampus', 'skor' => 2],
                ['nama' => 'Volunteer, Relawan Sosial & Forum Pemuda (Youth Exchange/Ekspedisi)', 'skor' => 2],
                ['nama' => 'Belum tahu, ingin diarahkan', 'skor' => 1],
            ];

            $now = now();
            foreach ($defaultPeluang as $p) {
                DB::table('peluang')->insert([
                    'nama' => $p['nama'],
                    'skor' => $p['skor'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 4. Update initial default skor minat berdasarkan referensi umum / excel
        DB::table('minat')->where('nama', 'like', '%Web%')->update(['skor' => 5]);
        DB::table('minat')->where('nama', 'like', '%Mobile%')->update(['skor' => 5]);
        DB::table('minat')->where('nama', 'like', '%Data%')->orWhere('nama', 'like', '%AI%')->update(['skor' => 5]);
        DB::table('minat')->where('nama', 'like', '%UI/UX%')->update(['skor' => 3]);
        DB::table('minat')->where('nama', 'like', '%Karya Tulis%')->orWhere('nama', 'like', '%KTI%')->update(['skor' => 3]);
        DB::table('minat')->where('nama', 'like', '%Public Speaking%')->update(['skor' => 1]);
        DB::table('minat')->where('nama', 'like', '%Seni%')->orWhere('nama', 'like', '%Musik%')->update(['skor' => 1]);

        // 5. Update initial default skor skill berdasarkan referensi excel
        DB::table('skill')->where('nama', 'like', '%Laravel%')->update(['skor' => 5]);
        DB::table('skill')->where('nama', 'like', '%Figma%')->update(['skor' => 4]);
        DB::table('skill')->where('nama', 'like', '%Illustrator%')->update(['skor' => 4]);
        DB::table('skill')->where('nama', 'like', '%HTML%')->update(['skor' => 3]);
    }

    public function down(): void
    {
        Schema::dropIfExists('peluang');

        if (Schema::hasColumn('skill', 'skor')) {
            Schema::table('skill', function (Blueprint $table) {
                $table->dropColumn('skor');
            });
        }

        if (Schema::hasColumn('minat', 'skor')) {
            Schema::table('minat', function (Blueprint $table) {
                $table->dropColumn('skor');
            });
        }
    }
};

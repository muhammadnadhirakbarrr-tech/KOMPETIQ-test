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
        Schema::table('asesmen', function (Blueprint $table) {
            if (!Schema::hasColumn('asesmen', 'minat_terpilih')) {
                $table->string('minat_terpilih', 255)->nullable()->after('id_mahasiswa');
            }
            if (!Schema::hasColumn('asesmen', 'skill_utama')) {
                $table->string('skill_utama', 255)->nullable()->after('minat_terpilih');
            }
            if (!Schema::hasColumn('asesmen', 'skill_tambahan')) {
                $table->string('skill_tambahan', 255)->nullable()->after('skill_utama');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            $table->dropColumn(['minat_terpilih', 'skill_utama', 'skill_tambahan']);
        });
    }
};

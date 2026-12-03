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
            if (!Schema::hasColumn('asesmen', 'peluang_terpilih')) {
                $table->text('peluang_terpilih')->nullable()->after('skill_tambahan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            if (Schema::hasColumn('asesmen', 'peluang_terpilih')) {
                $table->dropColumn('peluang_terpilih');
            }
        });
    }
};

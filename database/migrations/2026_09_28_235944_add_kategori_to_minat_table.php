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
        if (Schema::hasTable('minat') && !Schema::hasColumn('minat', 'kategori')) {
            Schema::table('minat', function (Blueprint $table) {
                $table->string('kategori', 100)->nullable()->after('nama');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('minat') && Schema::hasColumn('minat', 'kategori')) {
            Schema::table('minat', function (Blueprint $table) {
                $table->dropColumn('kategori');
            });
        }
    }
};

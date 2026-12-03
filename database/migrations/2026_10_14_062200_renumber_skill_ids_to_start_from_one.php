<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::statement('UPDATE `skill` SET `id_skill` = `id_skill` - 366 ORDER BY `id_skill` ASC');
        DB::statement('UPDATE `rekomendasi` SET `id_skill` = `id_skill` - 366');
        
        $nextId = (int) DB::table('skill')->max('id_skill') + 1;
        DB::statement("ALTER TABLE `skill` AUTO_INCREMENT = {$nextId}");
        
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::statement('UPDATE `skill` SET `id_skill` = `id_skill` + 366 ORDER BY `id_skill` DESC');
        DB::statement('UPDATE `rekomendasi` SET `id_skill` = `id_skill` + 366');
        
        $nextId = (int) DB::table('skill')->max('id_skill') + 1;
        DB::statement("ALTER TABLE `skill` AUTO_INCREMENT = {$nextId}");
        
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }
};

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

        // Renumber unique skills so their primary rows have sequential IDs 1..44
        $uniqueSkills = DB::table('skill')
            ->select('nama', DB::raw('MIN(id_skill) as current_min_id'))
            ->groupBy('nama')
            ->orderBy('current_min_id', 'asc')
            ->pluck('nama')
            ->toArray();

        $oldToNewIdMap = [];
        $newIdCounter = 1;
        $processedRowIds = [];

        foreach ($uniqueSkills as $nama) {
            $firstRow = DB::table('skill')
                ->where('nama', $nama)
                ->orderBy('id_skill', 'asc')
                ->first();

            if ($firstRow) {
                $oldToNewIdMap[$firstRow->id_skill] = $newIdCounter;
                $processedRowIds[] = $firstRow->id_skill;
                $newIdCounter++;
            }
        }

        $remainingRows = DB::table('skill')
            ->whereNotIn('id_skill', $processedRowIds)
            ->orderBy('id_skill', 'asc')
            ->get();

        foreach ($remainingRows as $row) {
            $oldToNewIdMap[$row->id_skill] = $newIdCounter;
            $newIdCounter++;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        foreach ($oldToNewIdMap as $oldId => $newId) {
            if ($oldId !== $newId) {
                DB::table('skill')->where('id_skill', $oldId)->update(['id_skill' => $oldId + 10000]);
                DB::table('rekomendasi')->where('id_skill', $oldId)->update(['id_skill' => $oldId + 10000]);
            }
        }

        foreach ($oldToNewIdMap as $oldId => $newId) {
            if ($oldId !== $newId) {
                DB::table('skill')->where('id_skill', $oldId + 10000)->update(['id_skill' => $newId]);
                DB::table('rekomendasi')->where('id_skill', $oldId + 10000)->update(['id_skill' => $newId]);
            }
        }

        $maxId = (int) DB::table('skill')->max('id_skill');
        $autoInc = $maxId + 1;
        DB::statement("ALTER TABLE `skill` AUTO_INCREMENT = {$autoInc}");

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op
    }
};

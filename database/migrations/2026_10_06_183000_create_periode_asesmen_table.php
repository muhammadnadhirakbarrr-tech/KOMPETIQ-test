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
        if (!Schema::hasTable('periode_asesmen')) {
            Schema::create('periode_asesmen', function (Blueprint $table) {
                $table->increments('id_periode');
                $table->string('nama', 255);
                $table->date('tgl_buka');
                $table->date('tgl_berakhir');
                $table->string('status', 50)->default('Aktif');
                $table->integer('total_respon')->nullable();
                $table->integer('total_target')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_asesmen');
    }
};

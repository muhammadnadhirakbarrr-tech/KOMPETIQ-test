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
        if (!Schema::hasTable('mahasiswa_ti')) {
            Schema::create('mahasiswa_ti', function (Blueprint $table) {
                $table->id('id_mahasiswa_ti');
                $table->string('nim', 50)->unique();
                $table->string('nama', 255);
                $table->string('email', 255)->unique();
                $table->string('angkatan', 10);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_ti');
    }
};

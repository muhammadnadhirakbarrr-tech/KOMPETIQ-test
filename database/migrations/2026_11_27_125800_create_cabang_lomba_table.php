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
        if (!Schema::hasTable('cabang_lomba')) {
            Schema::create('cabang_lomba', function (Blueprint $table) {
                $table->increments('id_cabang');
                $table->integer('id_lomba');
                $table->integer('id_minat')->nullable();
                $table->string('nama_cabang', 255);
                $table->integer('kuota')->default(3);
                $table->text('deskripsi')->nullable();
                $table->timestamps();

                $table->foreign('id_lomba', 'fk_cabang_lomba_lomba')
                    ->references('id_lomba')->on('lomba')
                    ->onDelete('cascade');

                $table->foreign('id_minat', 'fk_cabang_lomba_minat')
                    ->references('id_Minat')->on('minat')
                    ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabang_lomba');
    }
};

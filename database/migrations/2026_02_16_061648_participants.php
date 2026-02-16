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
           Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique(); // untuk tracking tanpa login
            $table->integer('total_score')->default(0);
            $table->string('level_result')->nullable();
            $table->string('nama_lengkap')->nullable();
            $table->string('no_whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->enum('pendidikan_terakhir', ['SMA', 'SMK', 'D3', 'S1'])->nullable();
            $table->string('minat_karier')->nullable();

            $table->enum('barcode_location', [
                'Pelita Grafia Fotocopy',
                'Shakum Coffee',
                'Fotocopy Sarjana',
            ])->nullable();

            $table->boolean('form_completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('participants');
    }
};

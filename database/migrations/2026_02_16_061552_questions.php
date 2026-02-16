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
         Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->integer('order')->default(0);
            $table->text('question_text');
            $table->json('options'); // Array of options: ['Sangat setuju', 'Setuju', etc]
            $table->json('scores'); // Score untuk setiap option: [4, 3, 2, 1]
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};

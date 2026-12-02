<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flashcards', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_en', 100);
            $table->string('title_id', 100);
            $table->string('chapter', 100);
            $table->string('sentence_en')->nullable();
            $table->string('sentence_id')->nullable();
            $table->string('pronunciation')->nullable();
            $table->string('image_path');
            $table->string('audio_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flashcards');
    }
};

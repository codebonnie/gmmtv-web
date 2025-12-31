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
        Schema::create('artist', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nickname')->nullable();
            $table->string('image')->nullable();

            // Bibliografi
            $table->text('biography')->nullable();
            $table->text('filmography')->nullable();
            $table->text('awards')->nullable();
            // Data pribadi
            $table->date('birth_date')->nullable();
            $table->text('education')->nullable();
            $table->string('nationality')->nullable();

            // Sosial Media
            $table->string('instagram_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('x_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artist');
    }
};

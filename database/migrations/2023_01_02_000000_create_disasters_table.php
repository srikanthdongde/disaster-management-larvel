<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create disasters table
 * Unit VI — Migrations
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disasters', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('icon', 10)->default('⚠️');
            $table->enum('category', ['Natural', 'Man-Made', 'Biological', 'Technological']);
            $table->enum('severity', ['Low', 'Medium', 'High', 'Extreme'])->default('Medium');
            $table->text('description');
            $table->string('regions')->nullable()->comment('Commonly affected regions in India');
            $table->string('season')->nullable();
            $table->json('warning_signs')->nullable();
            $table->json('before_tips')->nullable();
            $table->json('during_tips')->nullable();
            $table->json('after_tips')->nullable();
            $table->json('kit_items')->nullable()->comment('Disaster-specific kit items');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disasters');
    }
};

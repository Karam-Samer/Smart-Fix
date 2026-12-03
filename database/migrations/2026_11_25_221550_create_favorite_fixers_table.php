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
        Schema::create('favorite_fixers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained();

            $table->foreignId('fixer_id')->constrained();

            $table->unique(['client_id', 'fixer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorite_fixers');
    }
};

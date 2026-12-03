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
        Schema::create('fixers', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->string('password', 255);

            $table->enum('gender', ['male', 'female']);
            $table->date('birth_date');

            $table->enum('specialty', ['carpenter', 'plumber', 'electrician', 'house cleaner']);
            $table->text('bio');

            $table->string('phone', 20)->unique();
            $table->string('photo', 255)->nullable();

            $table->boolean('approved')->default(false);
            $table->unsignedInteger('reviewing_cost');

            $table->string('city', 255);
            $table->decimal('wallet', 10, 2)->default(0);
            $table->decimal('rate', 3, 2)->nullable();

            $table->boolean('online')->default(false);
            $table->boolean('is_banned')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fixers');
    }
};

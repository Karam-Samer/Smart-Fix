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
        Schema::create('system_money_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->nullable()->constrained();

            $table->foreignId('client_sender_id')->nullable()->constrained('clients');

            $table->nullableMorphs('receiver');

            $table->enum('type', [
                'charge_wallet',
                'fixer_earning',
                'platform_commission'
            ]);

            $table->decimal('amount', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_money_transactions');
    }
};

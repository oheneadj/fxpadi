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
        Schema::create('holdings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->foreignId('location_id')->constrained()->onDelete('cascade');
            $table->decimal('quantity', 20, 8)->default(0);
            $table->decimal('avg_cost', 20, 8)->default(0);
            $table->decimal('total_invested', 20, 2)->default(0);
            $table->decimal('current_price', 20, 8)->nullable();
            $table->decimal('current_value', 20, 2)->nullable();
            $table->decimal('unrealized_pnl', 20, 2)->nullable();
            $table->timestamps();

            $table->unique(['asset_id', 'location_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holdings');
    }
};

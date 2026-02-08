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
        Schema::table('holdings', function (Blueprint $table) {
            $table->decimal('quantity', 36, 18)->default(0)->change();
            $table->decimal('avg_cost', 36, 18)->default(0)->change();
            $table->decimal('total_invested', 36, 18)->default(0)->change();
            $table->decimal('current_price', 36, 18)->nullable()->change();
            $table->decimal('current_value', 36, 18)->nullable()->change();
            $table->decimal('unrealized_pnl', 36, 18)->nullable()->change();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('quantity', 36, 18)->change();
            $table->decimal('price_per_unit', 36, 18)->change();
            $table->decimal('total_cost', 36, 18)->change();
            $table->decimal('fee', 36, 18)->default(0)->change();
            
            // Check if columns exist before trying to change them, as they might be missing in some DBs based on review
            if (Schema::hasColumn('transactions', 'cost_basis')) {
                $table->decimal('cost_basis', 36, 18)->nullable()->change();
            }
            if (Schema::hasColumn('transactions', 'realized_pnl')) {
                $table->decimal('realized_pnl', 36, 18)->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('holdings', function (Blueprint $table) {
            $table->decimal('quantity', 20, 8)->default(0)->change();
            $table->decimal('avg_cost', 20, 8)->default(0)->change();
            $table->decimal('total_invested', 20, 2)->default(0)->change();
            $table->decimal('current_price', 20, 8)->nullable()->change();
            $table->decimal('current_value', 20, 2)->nullable()->change();
            $table->decimal('unrealized_pnl', 20, 2)->nullable()->change();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('quantity', 20, 8)->change();
            $table->decimal('price_per_unit', 20, 8)->change();
            $table->decimal('total_cost', 20, 2)->change();
            $table->decimal('fee', 20, 8)->default(0)->change();
            
            if (Schema::hasColumn('transactions', 'cost_basis')) {
                $table->decimal('cost_basis', 20, 2)->nullable()->change();
            }
            if (Schema::hasColumn('transactions', 'realized_pnl')) {
                $table->decimal('realized_pnl', 20, 2)->nullable()->change();
            }
        });
    }
};

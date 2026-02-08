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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('symbol');
            $table->string('name');
            $table->string('type'); // App\Enums\AssetType
            $table->string('network')->nullable();
            $table->string('coingecko_id')->nullable();
            $table->string('contract_address')->nullable();
            $table->string('logo_url')->nullable();
            $table->timestamps();

            $table->unique(['symbol', 'network']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};

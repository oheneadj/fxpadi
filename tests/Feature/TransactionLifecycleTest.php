<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Location;
use App\Models\User;
use App\Services\TransactionServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_buy_transaction_updates_holdings()
    {
        // Arrange
        $user = User::factory()->create();
        $asset = Asset::factory()->create(['symbol' => 'BTC']);
        $location = Location::factory()->create(['name' => 'Binance']);
        
        $this->actingAs($user);

        $service = app(TransactionServiceInterface::class);

        // Act
        $service->createTransaction([
            'asset_id' => $asset->id,
            'location_id' => $location->id,
            'type' => 'buy',
            'quantity' => 1.5,
            'price_per_unit' => 50000,
            'total_cost' => 75000,
            'fee' => 10,
            'transaction_date' => now(),
        ]);

        // Assert
        $this->assertDatabaseHas('holdings', [
            'asset_id' => $asset->id,
            'location_id' => $location->id,
            'quantity' => 1.5,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Asset;
use App\Models\Location;
use App\Models\Holding;
use App\Models\Transaction;
use App\Services\TransactionService;
use App\Services\PortfolioCalculator;
use App\Services\PriceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_creation_updates_holdings()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $asset = Asset::factory()->create(['name' => 'Bitcoin', 'symbol' => 'BTC']);
        $location = Location::factory()->create(['user_id' => $user->id, 'name' => 'Ledger']);

        // Mock PriceService
        $this->mock(\App\Services\PriceServiceInterface::class, function ($mock) {
            $mock->shouldReceive('getCurrentPrice')->andReturn(50000);
        });

        // Resolve service (PortfolioCalculator is auto-bound)
        $service = app(TransactionService::class);

        // Create Transaction
        $data = [
            'user_id' => $user->id,
            'asset_id' => $asset->id,
            'location_id' => $location->id,
            'type' => 'buy',
            'quantity' => 2.0,
            'price_per_unit' => 50000,
            'transaction_date' => now(),
            'total_cost' => 100000,
        ];

        $service->createTransaction($data);

        // Assert Holding created/updated
        $this->assertDatabaseHas('holdings', [
            'user_id' => $user->id,
            'asset_id' => $asset->id,
            'location_id' => $location->id,
            'quantity' => 2.0,
            'total_invested' => 100000,
        ]);
        
        $holding = Holding::where('user_id', $user->id)->first();
        $this->assertEquals(100000, $holding->current_value); // 2 * 50000
    }
}

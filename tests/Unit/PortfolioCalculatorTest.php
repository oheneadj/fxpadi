<?php

namespace Tests\Unit;

use App\Models\Holding;
use App\Services\PortfolioCalculator;
use App\Services\PriceServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Mockery;

class PortfolioCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_total_value_calculation()
    {
        // Arrange
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        $priceService = Mockery::mock(PriceServiceInterface::class);
        $priceService->shouldReceive('getCurrentPrice')->andReturn(100.0);

        // Seed some holdings
        $asset1 = \App\Models\Asset::factory()->create();
        $asset2 = \App\Models\Asset::factory()->create();
        $location = \App\Models\Location::factory()->create(['user_id' => $user->id]);

        Holding::factory()->create(['user_id' => $user->id, 'quantity' => 10, 'asset_id' => $asset1->id, 'location_id' => $location->id, 'current_value' => 1000]); // 10 * 100 = 1000
        Holding::factory()->create(['user_id' => $user->id, 'quantity' => 5, 'asset_id' => $asset2->id, 'location_id' => $location->id, 'current_value' => 500]);  // 5 * 100 = 500

        $calculator = new \App\Services\PortfolioCalculator($priceService);

        // Act
        $total = $calculator->getTotalValue();

        // Assert
        $this->assertEquals(1500.0, $total);
    }
}

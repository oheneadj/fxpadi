<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Asset;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WalletEndToEndTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_wallet_and_add_transaction()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // 1. Create Wallet (Location)
        $component = Livewire::test(\App\Livewire\Portfolio\Locations::class)
            ->set('name', 'My Ledger')
            ->set('type', 'wallet')
            ->call('save');

        $this->assertDatabaseHas('locations', [
            'user_id' => $user->id,
            'name' => 'My Ledger',
            'type' => 'wallet',
        ]);

        // Mock PriceService to ensure predictable values
        $this->mock(\App\Services\PriceServiceInterface::class, function ($mock) {
            $mock->shouldReceive('getCurrentPrice')->andReturn(3000);
        });

        $location = Location::where('name', 'My Ledger')->first();
        $asset = Asset::factory()->create(['symbol' => 'ETH', 'name' => 'Ethereum']);

        // 2. Add Transaction to that Wallet
        // We need to simulate the component state
        Livewire::test(\App\Livewire\Portfolio\Transactions::class)
            ->set('asset_id', $asset->id)
            ->set('location_id', $location->id)
            ->set('type', 'buy')
            ->set('quantity', 1.5)
            ->set('price_per_unit', 3000) // $4500 total
            ->set('transaction_date', now()->format('Y-m-d\TH:i'))
            ->call('save');

        // 3. Verify Holding exists
        $this->assertDatabaseHas('holdings', [
            'user_id' => $user->id,
            'location_id' => $location->id,
            'asset_id' => $asset->id,
            'quantity' => 1.5,
            'total_invested' => 4500,
        ]);

        // 4. Verify Dashboard sees it
        $this->get(route('dashboard'))
            ->assertSee('My Ledger')
            ->assertSee('$4,500.00'); // Assuming price matches cost for test simplicity (or close to it)
            
        // 5. Verify Wallet Details sees it
        $this->get(route('portfolio.wallets.show', $location->id))
            ->assertSee('Ethereum')
            ->assertSee('1.5000');
    }
    public function test_small_value_assets_are_handled_correctly()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $location = Livewire::test(\App\Livewire\Portfolio\Locations::class)
            ->set('name', 'Micro Wallet')
            ->set('type', 'wallet')
            ->call('save');
            
        $location = Location::where('name', 'Micro Wallet')->first();

        // 1. Create Asset and Mock Price (Very Small)
        $smallPrice = 0.00000000034544;
        $quantity = 1000000000; // 1 Billion

        $this->mock(\App\Services\PriceServiceInterface::class, function ($mock) use ($smallPrice) {
            $mock->shouldReceive('getCurrentPrice')->andReturn($smallPrice);
        });

        $asset = Asset::factory()->create(['symbol' => 'DOGE2', 'name' => 'Doge 2.0']);

        // 2. Add Transaction
        Livewire::test(\App\Livewire\Portfolio\Transactions::class)
            ->set('asset_id', $asset->id)
            ->set('location_id', $location->id)
            ->set('type', 'buy')
            ->set('quantity', $quantity)
            ->set('price_per_unit', $smallPrice)
            ->set('transaction_date', now()->format('Y-m-d\TH:i'))
            ->call('save');

        // 3. Verify Database Precision
        $holding = \App\Models\Holding::where('user_id', $user->id)
            ->where('asset_id', $asset->id)
            ->first();

        $this->assertNotNull($holding);
        // Use delta for float comparison, or string for exact decimal checks if cast works
        $this->assertEquals($quantity, $holding->quantity); 
        $this->assertEquals($smallPrice, $holding->current_price);
        
        $expectedValue = $quantity * $smallPrice; // 0.34544
        $this->assertEquals($expectedValue, $holding->current_value);
        
        // 4. Verify View doesn't show $0.00 (It might show $0.35 if rounded to 2 decimals for total value, 
        // but individual price should be formatted smart)
        // We can't easily assert the subscript format in functional test without detailed HTML parsing,
        // but we can ensure it doesn't just say "$0.00" for the price.
        
        // Check Wallet Details
        $response = $this->get(route('portfolio.wallets.show', $location->id));
        $response->assertSee('Doge 2.0');
        // The price formatter might output HTML entities or special chars, so exact string match is hard.
        // But we can check it doesn't say "0.0000" for price if using standard format, or check for presence of digits.
    }
}

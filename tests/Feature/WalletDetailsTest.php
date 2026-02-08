<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Location;
use App\Models\Asset;
use App\Models\Holding;
use App\Livewire\Portfolio\WalletDetails;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WalletDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_wallet_details_page()
    {
        $user = User::factory()->create();
        $location = Location::factory()->create(['user_id' => $user->id, 'name' => 'Test Wallet']);
        $asset = Asset::factory()->create(['name' => 'Bitcoin', 'symbol' => 'BTC']);
        
        Holding::factory()->create([
            'user_id' => $user->id,
            'location_id' => $location->id,
            'asset_id' => $asset->id,
            'quantity' => 2,
            'current_price' => 50000,
            'current_value' => 100000,
            'total_invested' => 80000,
            'unrealized_pnl' => 20000
        ]);

        $this->actingAs($user)
            ->get(route('portfolio.wallets.show', $location->id))
            ->assertStatus(200)
            ->assertSee('Test Wallet')
            ->assertSee('Bitcoin')
            ->assertSee('100,000.00'); // Check for formatted value
    }

    public function test_cannot_view_others_wallet()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $location = Location::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($user)
            ->get(route('portfolio.wallets.show', $location->id))
            ->assertStatus(403);
    }
}

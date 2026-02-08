<?php

namespace Tests\Feature;

use App\Livewire\Portfolio\Locations;
use App\Models\User;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LocationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_locations_page_renders_correctly()
    {
        $user = User::factory()->create();
        
        $this->actingAs($user)
            ->get(route('locations'))
            ->assertSuccessful()
            ->assertSeeLivewire(Locations::class);
    }

    public function test_it_displays_locations_with_calculated_values()
    {
        $user = User::factory()->create();
        $location = Location::factory()->create(['user_id' => $user->id, 'name' => 'My Test Wallet']);
        
        // Add some holdings to verify calculations
        $asset = \App\Models\Asset::factory()->create();
        \App\Models\Holding::factory()->create([
            'user_id' => $user->id,
            'location_id' => $location->id,
            'asset_id' => $asset->id,
            'current_value' => 1000
        ]);

        Livewire::actingAs($user)
            ->test(Locations::class)
            ->assertSee('My Test Wallet')
            ->assertSee('1,000.00'); // Check for formatted value
    }

    public function test_can_create_location()
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Locations::class)
            ->set('name', 'New Wallet')
            ->set('type', 'wallet')
            ->call('save')
            ->assertHasNoErrors(); // Ensure validation passes

        $this->assertDatabaseHas('locations', [
            'name' => 'New Wallet',
            'user_id' => $user->id
        ]);
    }
}

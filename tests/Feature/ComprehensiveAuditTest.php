<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Asset;
use App\Models\Location;
use App\Models\Transaction;
use App\Models\PriceAlert;
use App\Enums\TransactionType;
use App\Enums\LocationType;
use App\Enums\PriceAlertCondition;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class ComprehensiveAuditTest extends TestCase
{
    use RefreshDatabase;

    // --- Authentication & Profile ---

    public function test_user_can_register()
    {
        $response = $this->post('/register', [
            'name' => 'Audit User',
            'email' => 'audit@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => true,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/home'); 
    }

    public function test_profile_page_loads()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk();
    }

    // --- Dashboard & Navigation ---

    public function test_dashboard_loads_with_components()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeLivewire('portfolio.dashboard');
    }

    public function test_all_main_routes_are_accessible()
    {
        $user = User::factory()->create();
        $routes = [
            '/products',
            '/transactions',
            '/settings',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($user)->get($route);
            $response->assertOk();
        }
    }

    // --- Transactions ---

    public function test_transactions_crud_cycle()
    {
        $user = User::factory()->create();
        $asset = Asset::factory()->create();
        $location = Location::factory()->create(['user_id' => $user->id]);

        // 1. Load Page
        $this->actingAs($user)->get('/transactions')
            ->assertOk()
            ->assertSeeLivewire(\App\Livewire\Portfolio\Transactions::class);

        // 2. Create Transaction via Livewire
        Livewire::actingAs($user)
            ->test(\App\Livewire\Portfolio\Transactions::class)
            ->set('type', 'buy')
            ->set('asset_id', $asset->id)
            ->set('location_id', $location->id)
            ->set('quantity', 1.5)
            ->set('price_per_unit', 100)
            ->set('transaction_date', now()->format('Y-m-d\TH:i'))
            ->call('save')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'asset_id' => $asset->id,
            'quantity' => 1.5,
            'type' => 'buy'
        ]);

        // 3. Edit Transaction
        $transaction = Transaction::where('user_id', $user->id)->first();
        
        Livewire::actingAs($user)
            ->test(\App\Livewire\Portfolio\Transactions::class)
            ->call('edit', $transaction)
            ->assertSet('editingTransactionId', $transaction->id)
            ->set('quantity', 2.0)
            ->call('save');

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'quantity' => 2.0,
        ]);
    }

    // --- Settings ---

    public function test_settings_locations_crud()
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(\App\Livewire\Settings\Locations::class)
            ->set('name', 'My Ledger')
            ->set('type', LocationType::WALLET->value) // Assuming Enum setup
            ->set('is_custodial', false)
            ->call('save')
            ->assertDispatched('notify'); // Or 'location-saved'

        $this->assertDatabaseHas('locations', [
            'user_id' => $user->id,
            'name' => 'My Ledger',
            'type' => 'wallet'
        ]);
    }

    public function test_settings_alerts_crud()
    {
        $user = User::factory()->create();
        $asset = Asset::factory()->create();

        Livewire::actingAs($user)
            ->test(\App\Livewire\Settings\Alerts::class)
            ->set('asset_id', $asset->id)
            ->set('condition', 'above')
            ->set('threshold', 50000)
            ->set('enabled', true)
            ->call('save')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('price_alerts', [
            'user_id' => $user->id,
            'asset_id' => $asset->id,
            'threshold' => 50000
        ]);
    }

    public function test_settings_notifications_update()
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(\App\Livewire\Settings\Notifications::class)
            ->set('emailEnabled', true)
            ->set('smsEnabled', false)
            ->call('save')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('notification_settings', [
            'user_id' => $user->id,
            'channel' => \App\Enums\NotificationChannel::EMAIL->value,
            'enabled' => true,
        ]);

        $this->assertDatabaseHas('notification_settings', [
            'user_id' => $user->id,
            'channel' => \App\Enums\NotificationChannel::SMS->value,
            'enabled' => false,
        ]);
    }

    // --- Exports ---

    public function test_export_routes_work()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('export.transactions'));
        $response->assertOk(); 
        // Header assertions skipped for simplicity, essentially checking 200

        $response = $this->actingAs($user)->get(route('export.portfolio'));
        $response->assertOk(); // PDF generation check
    }

     // --- Assets ---
    
    public function test_asset_details_page_loads()
    {
        $user = User::factory()->create();
        $asset = Asset::factory()->create();

        $response = $this->actingAs($user)->get(route('portfolio.assets.show', $asset));
        $response->assertOk();
        $response->assertSeeLivewire(\App\Livewire\Portfolio\AssetDetails::class);
    }
}

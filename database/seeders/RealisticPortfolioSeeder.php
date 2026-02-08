<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Asset;
use App\Models\Location;
use App\Models\Holding;
use App\Models\Transaction;
use App\Models\PortfolioSnapshot;
use App\Enums\LocationType;
use App\Enums\AssetType;
use App\Enums\TransactionType;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class RealisticPortfolioSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Demo User
        $user = User::firstOrCreate(
            ['email' => 'demo@pigibag.com'],
            ['name' => 'Demo Trader', 'password' => Hash::make('password123')]
        );

        // 2. Create Assets with real CMC data
        $cryptoAssets = [
            ['symbol' => 'BTC', 'name' => 'Bitcoin', 'cmc_id' => 1, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/1.png'],
            ['symbol' => 'ETH', 'name' => 'Ethereum', 'cmc_id' => 1027, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/1027.png'],
            ['symbol' => 'SOL', 'name' => 'Solana', 'cmc_id' => 5426, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/5426.png'],
            ['symbol' => 'BNB', 'name' => 'BNB', 'cmc_id' => 1839, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/1839.png'],
            ['symbol' => 'XRP', 'name' => 'XRP', 'cmc_id' => 52, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/52.png'],
            ['symbol' => 'AVAX', 'name' => 'Avalanche', 'cmc_id' => 5805, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/5805.png'],
            ['symbol' => 'DOT', 'name' => 'Polkadot', 'cmc_id' => 6636, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/6636.png'],
            ['symbol' => 'LINK', 'name' => 'Chainlink', 'cmc_id' => 1975, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/1975.png'],
            ['symbol' => 'ADA', 'name' => 'Cardano', 'cmc_id' => 2010, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/2010.png'],
            ['symbol' => 'MATIC', 'name' => 'Polygon', 'cmc_id' => 3890, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/3890.png'],
            ['symbol' => 'DOGE', 'name' => 'Dogecoin', 'cmc_id' => 74, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/74.png'],
            ['symbol' => 'SHIB', 'name' => 'Shiba Inu', 'cmc_id' => 5994, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/5994.png'],
            ['symbol' => 'UNI', 'name' => 'Uniswap', 'cmc_id' => 7083, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/7083.png'],
            ['symbol' => 'ATOM', 'name' => 'Cosmos', 'cmc_id' => 3794, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/3794.png'],
            ['symbol' => 'ARB', 'name' => 'Arbitrum', 'cmc_id' => 11841, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/11841.png'],
            ['symbol' => 'OP', 'name' => 'Optimism', 'cmc_id' => 11840, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/11840.png'],
            ['symbol' => 'PEPE', 'name' => 'Pepe', 'cmc_id' => 24478, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/24478.png'],
            ['symbol' => 'USDT', 'name' => 'Tether', 'cmc_id' => 825, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/825.png'],
            ['symbol' => 'USDC', 'name' => 'USD Coin', 'cmc_id' => 3408, 'logo_url' => 'https://s2.coinmarketcap.com/static/img/coins/64x64/3408.png'],
        ];

        $assetModels = [];
        foreach ($cryptoAssets as $data) {
            $assetModels[$data['symbol']] = Asset::updateOrCreate(
                ['symbol' => $data['symbol']],
                [
                    'name' => $data['name'],
                    'type' => AssetType::CRYPTO,
                    'cmc_id' => $data['cmc_id'],
                    'logo_url' => $data['logo_url'],
                ]
            );
        }

        // 3. Create Wallet & Exchange Locations
        $locations = [
            ['name' => 'Ledger Nano X', 'type' => LocationType::WALLET, 'network' => 'Multi-Chain', 'wallet_address' => 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh'],
            ['name' => 'Metamask', 'type' => LocationType::WALLET, 'network' => 'Ethereum', 'wallet_address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F'],
            ['name' => 'Phantom', 'type' => LocationType::WALLET, 'network' => 'Solana', 'wallet_address' => 'AyT8TfMnSkvruhQKj9mZBFgWgb9jVG8NVZxKLvD59sKZ'],
            ['name' => 'Binance', 'type' => LocationType::EXCHANGE, 'network' => null, 'wallet_address' => null],
            ['name' => 'Coinbase', 'type' => LocationType::EXCHANGE, 'network' => null, 'wallet_address' => null],
            ['name' => 'Kraken', 'type' => LocationType::EXCHANGE, 'network' => null, 'wallet_address' => null],
            ['name' => 'Bybit', 'type' => LocationType::EXCHANGE, 'network' => null, 'wallet_address' => null],
        ];

        $locationModels = [];
        foreach ($locations as $data) {
            $locationModels[$data['name']] = Location::updateOrCreate(
                ['user_id' => $user->id, 'name' => $data['name']],
                [
                    'type' => $data['type'],
                    'network' => $data['network'],
                    'wallet_address' => $data['wallet_address'],
                    'notes' => 'Seeded location',
                ]
            );
        }

        // 4. Create realistic portfolio holdings with varied buy prices
        $holdings = [
            // Ledger - Long-term holds
            ['asset' => 'BTC', 'location' => 'Ledger Nano X', 'qty' => 0.85, 'avg_price' => 38500],
            ['asset' => 'ETH', 'location' => 'Ledger Nano X', 'qty' => 8.5, 'avg_price' => 2200],
            
            // Metamask - DeFi positions
            ['asset' => 'ETH', 'location' => 'Metamask', 'qty' => 2.3, 'avg_price' => 2450],
            ['asset' => 'LINK', 'location' => 'Metamask', 'qty' => 350, 'avg_price' => 14.20],
            ['asset' => 'UNI', 'location' => 'Metamask', 'qty' => 180, 'avg_price' => 8.50],
            ['asset' => 'ARB', 'location' => 'Metamask', 'qty' => 1500, 'avg_price' => 1.15],
            ['asset' => 'OP', 'location' => 'Metamask', 'qty' => 800, 'avg_price' => 2.30],
            ['asset' => 'PEPE', 'location' => 'Metamask', 'qty' => 50000000, 'avg_price' => 0.0000012],
            ['asset' => 'USDC', 'location' => 'Metamask', 'qty' => 5000, 'avg_price' => 1.00],
            
            // Phantom - Solana ecosystem
            ['asset' => 'SOL', 'location' => 'Phantom', 'qty' => 120, 'avg_price' => 85],
            
            // Binance - Active trading
            ['asset' => 'BNB', 'location' => 'Binance', 'qty' => 25, 'avg_price' => 280],
            ['asset' => 'XRP', 'location' => 'Binance', 'qty' => 5000, 'avg_price' => 0.52],
            ['asset' => 'DOGE', 'location' => 'Binance', 'qty' => 15000, 'avg_price' => 0.085],
            ['asset' => 'SHIB', 'location' => 'Binance', 'qty' => 100000000, 'avg_price' => 0.00001],
            ['asset' => 'USDT', 'location' => 'Binance', 'qty' => 3500, 'avg_price' => 1.00],
            
            // Coinbase - Diversified
            ['asset' => 'ADA', 'location' => 'Coinbase', 'qty' => 4000, 'avg_price' => 0.45],
            ['asset' => 'DOT', 'location' => 'Coinbase', 'qty' => 500, 'avg_price' => 6.80],
            ['asset' => 'ATOM', 'location' => 'Coinbase', 'qty' => 200, 'avg_price' => 9.50],
            ['asset' => 'AVAX', 'location' => 'Coinbase', 'qty' => 80, 'avg_price' => 32],
            ['asset' => 'MATIC', 'location' => 'Coinbase', 'qty' => 2500, 'avg_price' => 0.75],
        ];

        foreach ($holdings as $holding) {
            $this->addHolding(
                $user,
                $assetModels[$holding['asset']],
                $locationModels[$holding['location']],
                $holding['qty'],
                $holding['avg_price']
            );
        }

        // 5. Generate 60 days of portfolio history with realistic volatility
        $baseValue = 75000; // Starting value
        $volatility = 0.03; // 3% daily volatility

        for ($i = 60; $i >= 0; $i--) {
            // Simulate daily price movement with trend + random
            $trend = ($i < 30) ? 0.001 : -0.0005; // Uptrend in recent days
            $random = (rand(-100, 100) / 10000) * $volatility * 100;
            $change = $trend + $random;
            $baseValue = $baseValue * (1 + $change);

            // Clamp value to reasonable range
            $baseValue = max(50000, min(120000, $baseValue));

            PortfolioSnapshot::create([
                'user_id' => $user->id,
                'total_value' => round($baseValue, 2),
                'timestamp' => Carbon::now()->subDays($i)->setTime(rand(0, 23), rand(0, 59)),
            ]);
        }

        $this->command->info('✅ Realistic portfolio seeded for demo@pigibag.com');
        $this->command->info("   Assets: " . count($assetModels));
        $this->command->info("   Locations: " . count($locationModels));
        $this->command->info("   Holdings: " . count($holdings));
    }

    private function addHolding($user, $asset, $location, $qty, $avgPrice)
    {
        // Create or update holding
        Holding::updateOrCreate(
            ['location_id' => $location->id, 'asset_id' => $asset->id],
            [
                'user_id' => $user->id,
                'quantity' => $qty,
                'avg_cost' => $avgPrice,
                'total_invested' => $qty * $avgPrice,
                'current_price' => $avgPrice,
                'current_value' => $qty * $avgPrice,
                'unrealized_pnl' => 0,
            ]
        );

        // Create a buy transaction
        Transaction::create([
            'user_id' => $user->id,
            'asset_id' => $asset->id,
            'location_id' => $location->id,
            'type' => TransactionType::BUY,
            'quantity' => $qty,
            'price_per_unit' => $avgPrice,
            'total_cost' => $qty * $avgPrice,
            'fee' => ($qty * $avgPrice) * 0.001,
            'transaction_date' => Carbon::now()->subDays(rand(30, 365)),
            'notes' => 'Initial purchase',
        ]);

        // Maybe add a second transaction for realism
        if (rand(0, 100) > 60) {
            $additionalQty = $qty * (rand(10, 50) / 100);
            $priceVariance = $avgPrice * (1 + (rand(-20, 30) / 100));
            
            Transaction::create([
                'user_id' => $user->id,
                'asset_id' => $asset->id,
                'location_id' => $location->id,
                'type' => TransactionType::BUY,
                'quantity' => $additionalQty,
                'price_per_unit' => $priceVariance,
                'total_cost' => $additionalQty * $priceVariance,
                'fee' => ($additionalQty * $priceVariance) * 0.001,
                'transaction_date' => Carbon::now()->subDays(rand(5, 60)),
                'notes' => 'DCA purchase',
            ]);
        }
    }
}

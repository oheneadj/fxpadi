<?php

namespace App\Jobs;

use App\Models\Asset;
use App\Models\PriceSnapshot;
use App\Services\PriceServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SnapshotPricesJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(PriceServiceInterface $priceService): void
    {
        $assets = Asset::all();

        foreach ($assets as $asset) {
            try {
                $price = $priceService->getCurrentPrice($asset);
                
                PriceSnapshot::create([
                    'asset_id' => $asset->id,
                    'price' => $price,
                    'timestamp' => now(),
                    'source' => 'system'
                ]);
            } catch (\Exception $e) {
                Log::error("Failed to take price snapshot for {$asset->symbol}: " . $e->getMessage());
            }
        }
    }
}

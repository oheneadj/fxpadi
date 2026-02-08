<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class FetchPricesJob implements ShouldQueue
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
    public function handle(\App\Services\PriceServiceInterface $priceService, \App\Services\PortfolioCalculatorInterface $calculator): void
    {
        $priceService->fetchAllCurrentPrices();
        $calculator->updateHoldings();
    }
}

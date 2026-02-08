<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class PortfolioServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\PriceServiceInterface::class, function ($app) {
            return new \App\Services\PriceService([
                new \App\Services\Providers\CoinMarketCapProvider(),
                new \App\Services\Providers\BinanceProvider(),
                new \App\Services\Providers\AlphaVantageProvider(),
            ]);
        });

        $this->app->singleton(\App\Services\PortfolioCalculatorInterface::class, function ($app) {
            return new \App\Services\PortfolioCalculator(
                $app->make(\App\Services\PriceServiceInterface::class)
            );
        });

        $this->app->singleton(\App\Services\TransactionServiceInterface::class, function ($app) {
            return new \App\Services\TransactionService(
                $app->make(\App\Services\PortfolioCalculatorInterface::class)
            );
        });

        $this->app->singleton(\App\Services\ExportServiceInterface::class, \App\Services\ExportService::class);
        $this->app->singleton(\App\Services\NotificationServiceInterface::class, \App\Services\NotificationService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

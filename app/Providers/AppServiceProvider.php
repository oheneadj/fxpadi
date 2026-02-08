<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Services\TransactionServiceInterface::class, \App\Services\TransactionService::class);
        $this->app->bind(\App\Services\PortfolioCalculatorInterface::class, \App\Services\PortfolioCalculator::class);
        $this->app->bind(\App\Services\PriceServiceInterface::class, \App\Services\PriceService::class);
        $this->app->bind(\App\Services\ExportServiceInterface::class, \App\Services\ExportService::class);
        $this->app->bind(\App\Services\NotificationServiceInterface::class, \App\Services\NotificationService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\Team::observe(\App\Observers\ModelActivityObserver::class);
        \App\Models\TeamInvitation::observe(\App\Observers\ModelActivityObserver::class);

        // Register price formatting Blade directive
        \Illuminate\Support\Facades\Blade::directive('price', function ($expression) {
            return "<?php echo \App\Helpers\PriceFormatter::format($expression); ?>";
        });
    }
}
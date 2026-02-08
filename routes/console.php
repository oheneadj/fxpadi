<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new \App\Jobs\FetchPricesJob())->everyFiveMinutes();
Schedule::job(new \App\Jobs\UpdateHoldingsJob())->hourly();
Schedule::job(new \App\Jobs\CheckPriceAlertsJob())->everyMinute();
Schedule::job(new \App\Jobs\SendPortfolioDigestJob('daily'))->dailyAt('08:00');
Schedule::job(new \App\Jobs\SendPortfolioDigestJob('weekly'))->weeklyOn(0, '18:00'); // Sunday 6 PM
Schedule::job(new \App\Jobs\SnapshotPricesJob())->daily();
Schedule::job(new \App\Jobs\SnapshotPortfolioJob())->dailyAt('23:55');

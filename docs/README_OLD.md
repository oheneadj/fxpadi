# Portfolio Tracker

A personal portfolio management application built with Laravel to track cryptocurrency, stocks, and digital precious metals across multiple wallets and exchanges.

## Overview

This application provides a unified dashboard to monitor all your investments in one place, eliminating the need to check multiple exchanges, wallets, and brokers separately.

## Tech Stack

- **Backend:** Laravel 12 ()
- **Frontend:** React, JSX Inertia.js
- **Database:** MySQL 8.0+ / PostgreSQL 13+
- **Queue System:** Redis (for jobs and cache)
- **UI Framework:** Shadcn UI
- **Icons:** Hugeicons

## Features

### Core Functionality
- Manual transaction entry (buy/sell)
- Real-time price tracking across all assets
- Portfolio dashboard with live values
- Performance tracking (P&L, gains/losses)
- Multi-location tracking (exchanges, wallets, brokers)
- Historical price snapshots for charts

### Asset Types Supported
- **Cryptocurrency** (BTC, ETH, SOL, etc.)
- **Stocks** (AAPL, NVDA, TSLA, etc.)
- **Digital Precious Metals** (PAXG, digital gold/silver)

### Tracking Locations
- **Exchanges:** Binance, Coinbase, Kraken, etc.
- **Wallets:** MetaMask, Trust Wallet, Phantom, SafePal, etc.
- **Brokers:** Robinhood, E*TRADE, etc.

### Notifications
- **Daily Digest** - Morning portfolio summary
- **Weekly Summary** - Comprehensive weekly report
- **Real-time Alerts** - Price movements, threshold alerts
- **Channels:** Email, Telegram, SMS (optional)

### Intelligence Features
- Market overview in daily digest
- Portfolio health checks (concentration risk, correlation)
- Top gainers/losers tracking
- Trending market analysis

## Prerequisites

- PHP 8.2 or higher
- Composer 2.x
- Node.js 18+ and NPM
- MySQL 8.0+ or PostgreSQL 13+
- Redis (for queues and caching)

## Installation

### 1. Clone Repository
```bash
git clone <repository-url>
cd portfolio-tracker
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Environment Variables

Edit `.env` file:

```env
APP_NAME="Portfolio Tracker"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_tracker
DB_USERNAME=your_username
DB_PASSWORD=your_password

QUEUE_CONNECTION=redis
CACHE_DRIVER=redis
SESSION_DRIVER=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourapp.com
MAIL_FROM_NAME="${APP_NAME}"

# Telegram Bot (for notifications)
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_CHAT_ID=your_chat_id

# SMS (optional - Twilio)
TWILIO_SID=your_sid
TWILIO_AUTH_TOKEN=your_token
TWILIO_PHONE_NUMBER=your_number
```

### 5. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets
```bash
npm run build
```

### 7. Start Queue Worker
```bash
php artisan queue:work
```

### 8. Start Scheduler (in production)
Add to crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### 9. Serve Application
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## API Integrations

### 1. CoinGecko API (Cryptocurrency Prices)

**Provider:** CoinGecko  
**Endpoint:** https://api.coingecko.com/api/v3  
**Rate Limits:** Free tier - 10-30 calls/minute  
**Documentation:** https://www.coingecko.com/en/api/documentation

**Setup:**
```env
COINGECKO_API_KEY=your_api_key  # Optional for free tier
```

**Usage:**
```php
// Fetch current prices
GET /simple/price?ids=bitcoin,ethereum&vs_currencies=usd

// Fetch historical data
GET /coins/{id}/market_chart?vs_currency=usd&days=30
```

**Rate Limiting Strategy:**
- Batch requests for multiple coins
- Cache prices for 5 minutes
- Implement exponential backoff on failures

### 2. Alpha Vantage (Stock Prices)

**Provider:** Alpha Vantage  
**Endpoint:** https://www.alphavantage.co  
**Rate Limits:** Free tier - 5 calls/minute, 500 calls/day  
**Documentation:** https://www.alphavantage.co/documentation/

**Setup:**
```env
ALPHA_VANTAGE_API_KEY=your_api_key
```

**Usage:**
```php
// Get quote
GET /query?function=GLOBAL_QUOTE&symbol=IBM&apikey=YOUR_KEY

// Intraday data
GET /query?function=TIME_SERIES_INTRADAY&symbol=IBM&interval=5min&apikey=YOUR_KEY
```

**Rate Limiting Strategy:**
- Update stock prices every 15 minutes (market hours)
- Update once daily (after market close)
- Cache aggressively during non-market hours

### 3. Alternative: Yahoo Finance (Unofficial)

**Library:** `scheb/yahoo-finance-api`  
**No API Key Required**  
**Documentation:** https://github.com/scheb/yahoo-finance-api

**Installation:**
```bash
composer require scheb/yahoo-finance-api
```

**Usage:**
```php
$client = new \Scheb\YahooFinanceApi\ApiClient();
$quote = $client->getQuote('AAPL');
```

### 4. Telegram Bot API (Notifications)

**Provider:** Telegram  
**Documentation:** https://core.telegram.org/bots/api

**Setup:**
1. Create bot via @BotFather on Telegram
2. Get bot token
3. Get your chat ID (send message to bot, then check https://api.telegram.org/bot<TOKEN>/getUpdates)

```env
TELEGRAM_BOT_TOKEN=123456789:ABCdefGHIjklMNOpqrsTUVwxyz
TELEGRAM_CHAT_ID=123456789
```

**Laravel Package:**
```bash
composer require laravel-notification-channels/telegram
```

**Usage:**
```php
use NotificationChannels\Telegram\TelegramMessage;

public function toTelegram($notifiable)
{
    return TelegramMessage::create()
        ->to($this->chatId)
        ->content("Your portfolio is up 5% today!");
}
```

### 5. Twilio (SMS - Optional)

**Provider:** Twilio  
**Documentation:** https://www.twilio.com/docs/sms

**Setup:**
```env
TWILIO_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_PHONE_NUMBER=+1234567890
```

**Installation:**
```bash
composer require twilio/sdk
```

**Cost:** ~$0.0075 per SMS (US)

## Scheduled Jobs

Configure in `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Price updates
    $schedule->job(new FetchCryptoPrices)->everyFiveMinutes();
    $schedule->job(new FetchStockPrices)->everyFifteenMinutes();
    $schedule->job(new UpdateHoldings)->everyFiveMinutes();
    
    // Notifications
    $schedule->job(new SendDailyDigest)->dailyAt('08:00');
    $schedule->job(new SendWeeklySummary)->weeklyOn(7, '18:00'); // Sunday 6pm
    $schedule->job(new CheckPriceAlerts)->everyMinute();
    
    // Cleanup
    $schedule->command('telescope:prune')->daily();
}
```

## Project Structure

```
app/
├── Models/              # Eloquent models
├── Http/Controllers/    # Resource controllers
├── Services/           # Business logic services
├── Jobs/               # Queue jobs
├── Notifications/      # Notification classes
└── Enums/              # Enum classes

resources/
├── js/
│   ├── Components/    # Shadcn/Custom React components
│   ├── Layouts/       # Page layouts
│   ├── Pages/         # Inertia pages
│   └── lib/           # Utilities (cn, etc.)
├── css/               # Tailwind CSS
└── views/             # Blade entry point (app.blade.php)

database/
├── migrations/        # Database migrations
└── seeders/          # Database seeders
```

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Queue Monitoring
```bash
php artisan queue:monitor
```

## Deployment

### Production Checklist

1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Run migrations: `php artisan migrate --force`
3. Optimize: `php artisan optimize`
4. Cache config: `php artisan config:cache`
5. Cache routes: `php artisan route:cache`
6. Set up supervisor for queue workers
7. Configure SSL certificate
8. Set up scheduled tasks in crontab

### Supervisor Configuration

Create `/etc/supervisor/conf.d/portfolio-tracker.conf`:

```ini
[program:portfolio-tracker-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/worker.log
stopwaitsecs=3600
```

## Troubleshooting

### Price Fetching Issues
- Check API rate limits
- Verify API keys in `.env`
- Check queue worker is running: `php artisan queue:work`
- Review logs: `storage/logs/laravel.log`

### Notification Issues
- Verify Telegram bot token and chat ID
- Test email configuration: `php artisan tinker` then `Mail::raw('test', fn($m) => $m->to('your@email.com')->subject('test'));`
- Check queue is processing: `php artisan queue:listen`

### Performance Issues
- Enable Redis caching
- Optimize database queries (use eager loading)
- Run `php artisan optimize`

## Security

- Never commit `.env` file
- Rotate API keys regularly
- Use HTTPS in production
- Enable rate limiting on routes
- Keep Laravel and dependencies updated

## License

Personal Use Only

## Support

For issues or questions, refer to:
- Laravel Documentation: https://laravel.com/docs
- React Documentation: https://react.dev
- Inertia.js Documentation: https://inertiajs.com
- Shadcn UI Documentation: https://ui.shadcn.com
- Hugeicons Documentation: https://hugeicons.com
- Project Documentation: See REQUIREMENTS.md and ARCHITECTURE.md

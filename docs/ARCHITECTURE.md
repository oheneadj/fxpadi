# Architecture Documentation

## System Overview

Portfolio Tracker is a Laravel-based web application designed for personal portfolio management. It aggregates investment data from multiple sources and provides real-time tracking with intelligent notifications.

---

## Architecture Pattern

**Pattern:** Service-Oriented Architecture with Repository Pattern (optional)

**Key Principles:**
- **Separation of Concerns:** Business logic in services, presentation in Livewire components
- **Single Responsibility:** Each class/service has one clear purpose
- **Dependency Injection:** Services injected via constructor
- **Event-Driven:** Asynchronous tasks handled via jobs and events

---

## High-Level Architecture

```
┌─────────────────────────────────────────────────────────┐
│                      User Interface                      │
│                  (Browser / Mobile)                      │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                  Frontend Layer                          │
│  ┌──────────────────────────────────────────────────┐  │
│  │         Livewire Components + Alpine.js          │  │
│  │  (Dashboard, Forms, Charts, Notifications)       │  │
│  └──────────────────────────────────────────────────┘  │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                 Application Layer                        │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │ Controllers  │  │   Services   │  │   Events     │  │
│  │              │  │              │  │              │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                   Domain Layer                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │   Models     │  │    Enums     │  │   Policies   │  │
│  │              │  │              │  │              │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│              Infrastructure Layer                        │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │   Database   │  │    Cache     │  │    Queue     │  │
│  │   (MySQL)    │  │   (Redis)    │  │   (Redis)    │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
└─────────────────────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│               External Services                          │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │  CoinGecko   │  │AlphaVantage  │  │  Telegram    │  │
│  │     API      │  │     API      │  │     API      │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
└─────────────────────────────────────────────────────────┘
```

---

## Directory Structure

```
portfolio-tracker/
├── app/
│   ├── Console/
│   │   └── Kernel.php              # Scheduled jobs configuration
│   │
│   ├── Enums/
│   │   ├── AssetType.php           # crypto, stock, metal
│   │   ├── TransactionType.php     # buy, sell
│   │   ├── LocationType.php        # wallet, exchange, broker
│   │   ├── NotificationChannel.php # email, telegram, sms
│   │   └── NotificationFrequency.php # realtime, daily, weekly
│   │
│   ├── Events/
│   │   ├── TransactionCreated.php
│   │   ├── PricesUpdated.php
│   │   └── PriceAlertTriggered.php
│   │
│   ├── Exceptions/
│   │   ├── PriceFetchException.php
│   │   └── CalculationException.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── TransactionController.php
│   │   │   └── SettingsController.php
│   │   │
│   │   ├── Requests/
│   │   │   ├── TransactionRequest.php
│   │   │   └── NotificationSettingRequest.php
│   │   │
│   │   └── Middleware/
│   │       └── EnsureUserOwnsResource.php
│   │
│   ├── Jobs/
│   │   ├── FetchCryptoPrices.php      # Every 5 minutes
│   │   ├── FetchStockPrices.php       # Every 15 minutes
│   │   ├── UpdateHoldings.php         # After price updates
│   │   ├── SendDailyDigest.php        # Daily at 8 AM
│   │   ├── SendWeeklySummary.php      # Sunday 6 PM
│   │   ├── CheckPriceAlerts.php       # Every minute
│   │   └── SnapshotPrices.php         # Daily at midnight
│   │
│   ├── Listeners/
│   │   ├── UpdateHoldingsOnTransaction.php
│   │   ├── SendTransactionNotification.php
│   │   └── CachePriceSnapshot.php
│   │
│   ├── Livewire/
│   │   ├── Portfolio/
│   │   │   ├── Dashboard.php          # Main portfolio view
│   │   │   ├── AssetPerformance.php   # Individual asset details
│   │   │   ├── LocationBreakdown.php  # Holdings by location
│   │   │   └── PerformanceChart.php   # Chart component
│   │   │
│   │   ├── Transactions/
│   │   │   ├── TransactionForm.php    # Add/edit transactions
│   │   │   ├── TransactionList.php    # Transaction history
│   │   │   └── AssetSearch.php        # Asset autocomplete
│   │   │
│   │   └── Settings/
│   │       ├── NotificationPreferences.php
│   │       ├── LocationManager.php     # Manage wallets/exchanges
│   │       └── PriceAlerts.php        # Configure alerts
│   │
│   ├── Models/
│   │   ├── Asset.php
│   │   ├── Location.php
│   │   ├── Transaction.php
│   │   ├── Holding.php
│   │   ├── PriceSnapshot.php
│   │   ├── NotificationSetting.php
│   │   └── PriceAlert.php
│   │
│   ├── Notifications/
│   │   ├── DailyDigest.php
│   │   ├── WeeklySummary.php
│   │   ├── PriceAlert.php
│   │   ├── TransactionCreated.php
│   │   └── Channels/
│   │       └── TelegramChannel.php
│   │
│   └── Services/
│       ├── PriceService.php           # Fetch prices from APIs
│       ├── PortfolioCalculator.php    # Calculate holdings, P&L
│       ├── TransactionService.php     # Transaction business logic
│       ├── NotificationService.php    # Send notifications
│       └── MarketIntelligence.php     # Market analysis
│
├── config/
│   ├── portfolio.php                  # Custom config
│   └── services.php                   # API credentials
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_create_assets_table.php
│   │   ├── 2024_01_02_create_locations_table.php
│   │   ├── 2024_01_03_create_transactions_table.php
│   │   ├── 2024_01_04_create_holdings_table.php
│   │   ├── 2024_01_05_create_price_snapshots_table.php
│   │   ├── 2024_01_06_create_notification_settings_table.php
│   │   └── 2024_01_07_create_price_alerts_table.php
│   │
│   ├── seeders/
│   │   ├── AssetSeeder.php            # Seed common assets
│   │   └── NotificationSettingSeeder.php
│   │
│   └── factories/
│       ├── TransactionFactory.php
│       └── HoldingFactory.php
│
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   ├── card.blade.php
│   │   │   ├── button.blade.php
│   │   │   ├── form-input.blade.php
│   │   │   ├── select.blade.php
│   │   │   └── table.blade.php
│   │   │
│   │   ├── livewire/
│   │   │   ├── portfolio/
│   │   │   │   ├── dashboard.blade.php
│   │   │   │   ├── asset-performance.blade.php
│   │   │   │   └── location-breakdown.blade.php
│   │   │   │
│   │   │   └── transactions/
│   │   │       ├── transaction-form.blade.php
│   │   │       └── transaction-list.blade.php
│   │   │
│   │   └── layouts/
│   │       ├── app.blade.php
│   │       └── guest.blade.php
│   │
│   └── css/
│       └── app.css
│
├── routes/
│   ├── web.php
│   └── console.php
│
└── tests/
    ├── Feature/
    │   ├── TransactionTest.php
    │   └── PortfolioTest.php
    │
    └── Unit/
        ├── PortfolioCalculatorTest.php
        └── PriceServiceTest.php
```

---

## Data Flow

### 1. Transaction Entry Flow

```
User Input (Livewire Form)
    │
    ▼
TransactionForm::submit()
    │
    ▼
Validation (TransactionRequest)
    │
    ▼
TransactionService::create()
    │
    ├──► Create Transaction record
    │
    └──► Dispatch TransactionCreated event
         │
         ├──► UpdateHoldingsOnTransaction listener
         │    └──► PortfolioCalculator::updateHoldings()
         │
         └──► SendTransactionNotification listener
              └──► NotificationService::send()
```

### 2. Price Update Flow

```
Scheduled Job (Every 5 min for crypto)
    │
    ▼
FetchCryptoPrices::handle()
    │
    ▼
PriceService::fetchCryptoPrices()
    │
    ├──► HTTP Request to CoinGecko API
    │
    ├──► Store in PriceSnapshot table
    │
    ├──► Cache::put('price.{asset_id}', $price, 300)
    │
    └──► Dispatch PricesUpdated event
         │
         └──► UpdateHoldings job
              └──► Recalculate all holding values
```

### 3. Dashboard Load Flow

```
User visits /dashboard
    │
    ▼
DashboardController::index()
    │
    ▼
Portfolio\Dashboard Livewire component
    │
    ▼
mount() → loadPortfolioData()
    │
    ├──► PortfolioCalculator::getTotalValue()
    │    └──► Query Holdings table
    │
    ├──► PortfolioCalculator::getTodayChange()
    │    └──► Compare with yesterday's snapshot
    │
    ├──► PortfolioCalculator::groupByAssetClass()
    │    └──► Group holdings by asset type
    │
    └──► PortfolioCalculator::groupByLocation()
         └──► Group holdings by location
```

### 4. Notification Flow

```
Scheduled Job (Daily at 8 AM)
    │
    ▼
SendDailyDigest::handle()
    │
    ├──► PortfolioCalculator::getTotalValue()
    ├──► PortfolioCalculator::getTodayChange()
    ├──► PortfolioCalculator::getTopMovers()
    └──► MarketIntelligence::getMarketOverview()
         │
         ▼
    NotificationService::send()
         │
         ├──► DailyDigest notification
         │
         └──► Route to enabled channels
              ├──► Email (via Mail)
              ├──► Telegram (via TelegramChannel)
              └──► SMS (via Twilio)
```

---

## Database Schema

### Entity Relationship Diagram

```
┌─────────────┐
│   Assets    │
│─────────────│
│ id          │◄─────┐
│ symbol      │      │
│ name        │      │
│ type        │      │
│ network     │      │
└─────────────┘      │
                     │
                     │ asset_id
                     │
┌─────────────┐      │     ┌──────────────┐
│  Locations  │      │     │ Transactions │
│─────────────│      │     │──────────────│
│ id          │◄─────┼─────┤ id           │
│ name        │      │     │ asset_id     │
│ type        │      │     │ location_id  │◄────┐
│ network     │      │     │ type         │     │
└─────────────┘      │     │ quantity     │     │
      ▲              │     │ price_per_unit     │
      │              │     │ total_cost   │     │
      │ location_id  │     │ fee          │     │
      │              │     │ date         │     │
      │              │     └──────────────┘     │
      │              │                          │
      │              │                          │
┌─────────────┐      │                          │
│  Holdings   │      │                          │
│─────────────│      │                          │
│ id          │      │                          │
│ asset_id    │──────┘                          │
│ location_id │────────────────────────────────┘
│ quantity    │
│ avg_cost    │
│ current_value│
│ unrealized_pnl│
└─────────────┘
      ▲
      │
      │ asset_id
      │
┌──────────────────┐
│ PriceSnapshots   │
│──────────────────│
│ id               │
│ asset_id         │
│ price            │
│ timestamp        │
│ source           │
└──────────────────┘
```

### Table Descriptions

#### `assets`
Stores all tradable assets (cryptocurrencies, stocks, metals).

**Key Fields:**
- `symbol`: Ticker/symbol (BTC, AAPL, PAXG)
- `type`: Enum (crypto, stock, metal)
- `network`: For crypto (ETH, BSC, SOL, etc.)
- `coingecko_id`: API reference for price fetching

**Indexes:**
- Primary: `id`
- Unique: `symbol`, `network` (composite for multi-chain tokens)

#### `locations`
Stores wallets, exchanges, and brokers where assets are held.

**Key Fields:**
- `name`: User-friendly name (e.g., "MetaMask - Main")
- `type`: Enum (wallet, exchange, broker)
- `network`: For wallets (ETH, BSC, etc.)
- `wallet_address`: Optional reference

**Indexes:**
- Primary: `id`
- Index: `type`

#### `transactions`
Immutable log of all buy/sell transactions.

**Key Fields:**
- `asset_id`: FK to assets
- `location_id`: FK to locations
- `type`: Enum (buy, sell)
- `quantity`: Decimal(20,8) for precision
- `price_per_unit`: Decimal(20,8)
- `total_cost`: Decimal(20,2)
- `fee`: Transaction fees
- `transaction_date`: When transaction occurred

**Indexes:**
- Primary: `id`
- Foreign: `asset_id`, `location_id`
- Composite: `(asset_id, transaction_date)` for queries
- Index: `type`, `transaction_date`

#### `holdings`
Computed/cached current holdings with values.

**Key Fields:**
- `asset_id`: FK to assets
- `location_id`: FK to locations
- `quantity`: Current quantity held
- `avg_cost`: Weighted average cost basis
- `total_invested`: Sum of purchase costs
- `current_price`: Latest price (from cache/API)
- `current_value`: Quantity × Current Price
- `unrealized_pnl`: Current Value - Total Invested

**Indexes:**
- Primary: `id`
- Unique: `(asset_id, location_id)` composite
- Foreign: `asset_id`, `location_id`

**Note:** This is a denormalized table for performance. Recalculated on price updates and transactions.

#### `price_snapshots`
Historical price data for charting and analysis.

**Key Fields:**
- `asset_id`: FK to assets
- `price`: Decimal(20,8)
- `timestamp`: When price was recorded
- `source`: API source (coingecko, alphavantage)

**Indexes:**
- Primary: `id`
- Foreign: `asset_id`
- Composite: `(asset_id, timestamp)` for time-series queries

#### `notification_settings`
User preferences for notifications.

**Key Fields:**
- `channel`: Enum (email, telegram, sms)
- `frequency`: Enum (realtime, daily, weekly)
- `enabled`: Boolean
- `config`: JSON for channel-specific settings

#### `price_alerts`
User-defined price alerts.

**Key Fields:**
- `asset_id`: FK to assets
- `condition`: Enum (above, below, change_percent)
- `threshold`: Decimal value
- `enabled`: Boolean
- `last_triggered_at`: Prevent spam

---

## Services Layer

### 1. PriceService

**Responsibility:** Fetch and cache prices from external APIs.

**Methods:**
```php
fetchCryptoPrices(): void
fetchStockPrices(): void
getCurrentPrice(Asset $asset): ?float
getPriceHistory(Asset $asset, int $days): Collection
```

**Implementation Notes:**
- Rate limiting (batch requests)
- Exponential backoff on failures
- Cache prices (5 min for crypto, 15 min for stocks)
- Fallback to cached prices if API unavailable

### 2. PortfolioCalculator

**Responsibility:** Calculate all portfolio metrics.

**Methods:**
```php
getTotalValue(): float
getTodayChange(): array
getWeekChange(): array
groupByAssetClass(): Collection
groupByLocation(): Collection
getTopPerformers(string $type, int $limit = 5): Collection
calculateUnrealizedPnL(Holding $holding): array
calculateRealizedPnL(?Carbon $startDate = null, ?Carbon $endDate = null): array
updateHoldings(?Transaction $transaction = null): void
```

**Implementation Notes:**
- Caches results (1-5 min TTL)
- Efficient queries (eager loading)
- Handles partial sells with weighted average cost

### 3. TransactionService

**Responsibility:** Handle transaction creation and updates.

**Methods:**
```php
create(array $data): Transaction
update(Transaction $transaction, array $data): Transaction
delete(Transaction $transaction): void
```

**Implementation Notes:**
- Validates business rules
- Triggers events for downstream processing
- Maintains data integrity (transactions immutable after creation)

### 4. NotificationService

**Responsibility:** Send notifications across channels.

**Methods:**
```php
sendDailyDigest(): void
sendWeeklySummary(): void
sendPriceAlert(PriceAlert $alert, Asset $asset): void
sendTransactionNotification(Transaction $transaction): void
```

**Implementation Notes:**
- Checks user preferences before sending
- Queues notifications for async delivery
- Tracks notification history
- Implements quiet hours

### 5. MarketIntelligence

**Responsibility:** Provide market analysis and insights.

**Methods:**
```php
getMarketOverview(): array
getTrendingAssets(): Collection
analyzePortfolioHealth(): array
getConcentrationRisk(): float
getCorrelationMatrix(): array
```

**Implementation Notes:**
- Fetches external market data
- Calculates statistical metrics
- Provides actionable insights

---

## Caching Strategy

### Cache Layers

**1. Price Cache**
```php
Cache::remember("price.{$assetId}", 300, function() {
    return $this->priceService->fetchPrice($asset);
});
```
- TTL: 5 minutes (crypto), 15 minutes (stocks)
- Reduces API calls
- Fallback for API failures

**2. Holdings Cache**
```php
Cache::remember("holdings.total", 60, function() {
    return Holding::sum('current_value');
});
```
- TTL: 1 minute
- Invalidated on transactions or price updates
- Speeds up dashboard load

**3. Query Result Cache**
```php
Cache::remember("portfolio.byAssetClass", 300, function() {
    return $this->portfolioCalculator->groupByAssetClass();
});
```
- TTL: 5 minutes
- Expensive calculations
- Tagged cache for easy invalidation

### Cache Invalidation

**Events that trigger cache clear:**
- `TransactionCreated` → Clear holdings cache
- `PricesUpdated` → Clear portfolio metrics cache
- `HoldingUpdated` → Clear specific holding cache

---

## Queue System

### Queue Configuration

**Driver:** Redis  
**Workers:** 2 concurrent workers  
**Retry Strategy:** 3 attempts with exponential backoff

### Job Priorities

**High Priority (immediate):**
- `SendPriceAlert` (real-time notifications)
- `SendTransactionNotification`

**Normal Priority (5-15 min delay acceptable):**
- `FetchCryptoPrices`
- `FetchStockPrices`
- `UpdateHoldings`

**Low Priority (can be delayed):**
- `SendDailyDigest`
- `SendWeeklySummary`
- `SnapshotPrices`

### Scheduled Jobs

```php
// In app/Console/Kernel.php
$schedule->job(new FetchCryptoPrices)->everyFiveMinutes();
$schedule->job(new FetchStockPrices)->everyFifteenMinutes();
$schedule->job(new UpdateHoldings)->everyFiveMinutes();
$schedule->job(new SendDailyDigest)->dailyAt('08:00');
$schedule->job(new SendWeeklySummary)->weeklyOn(7, '18:00');
$schedule->job(new CheckPriceAlerts)->everyMinute();
$schedule->job(new SnapshotPrices)->dailyAt('00:00');
```

---

## Security Considerations

### 1. API Key Storage
- Store in `.env` file (never commit)
- Use Laravel's config system
- Rotate keys regularly

### 2. Data Validation
- Form Request validation for all user input
- Type-hinting in methods
- Database constraints

### 3. CSRF Protection
- Enabled by default for all POST requests
- Livewire components automatically protected

### 4. SQL Injection Prevention
- Eloquent ORM (parameterized queries)
- Never use raw queries with user input

### 5. XSS Prevention
- Blade templating escapes output by default
- Use `{!! !!}` sparingly and only for trusted content

---

## Performance Optimization

### 1. Database
- Proper indexing on lookup columns
- Eager loading to prevent N+1 queries
- Database query caching for expensive calculations

### 2. Caching
- Redis for cache and sessions
- Cache portfolio metrics (1-5 min TTL)
- Cache API responses

### 3. Queue System
- Offload heavy tasks to background jobs
- Batch API requests
- Rate limiting

### 4. Frontend
- Livewire for reactive components (reduce full page loads)
- Alpine.js for client-side interactivity
- Lazy loading for charts and heavy components

---

## Monitoring & Logging

### Logging Strategy

**Channels:**
- `daily` - Application logs
- `slack` - Critical errors (optional)
- `stderr` - Production errors

**What to Log:**
```php
// API failures
Log::error('Failed to fetch crypto prices', [
    'error' => $e->getMessage(),
    'asset_ids' => $assetIds,
]);

// Calculation errors
Log::warning('Negative holding quantity detected', [
    'holding_id' => $holding->id,
    'quantity' => $holding->quantity,
]);

// Performance issues
Log::info('Slow query detected', [
    'query' => $query,
    'duration' => $duration,
]);
```

### Health Checks

**Endpoints:**
- `/health` - Basic health check
- `/health/database` - Database connectivity
- `/health/cache` - Redis connectivity
- `/health/queue` - Queue worker status

---

## Testing Strategy

### Unit Tests
- Service methods (calculations, API calls)
- Model methods
- Helpers and utilities

### Feature Tests
- Transaction creation flow
- Portfolio dashboard rendering
- Notification sending
- API integration

### Manual Testing Checklist
- [ ] Add transaction (buy)
- [ ] Add transaction (sell)
- [ ] View portfolio dashboard
- [ ] Check price updates
- [ ] Test daily digest
- [ ] Test price alerts
- [ ] Export data

---

## Deployment Architecture

```
┌──────────────────────────────────────────┐
│          Web Server (Nginx)              │
│  - Serves static assets                  │
│  - Reverse proxy to PHP-FPM              │
└────────────────┬─────────────────────────┘
                 │
                 ▼
┌──────────────────────────────────────────┐
│         PHP-FPM (Laravel App)            │
│  - Handles HTTP requests                 │
│  - Runs Livewire components              │
└────────────────┬─────────────────────────┘
                 │
       ┌─────────┴─────────┐
       ▼                   ▼
┌─────────────┐    ┌──────────────┐
│   MySQL     │    │    Redis     │
│  Database   │    │ Cache+Queue  │
└─────────────┘    └──────────────┘
                          │
                          ▼
              ┌───────────────────────┐
              │   Queue Workers       │
              │  - Process jobs       │
              │  - Send notifications │
              └───────────────────────┘
```

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure SSL certificate
- [ ] Set up Supervisor for queue workers
- [ ] Configure cron for scheduled tasks
- [ ] Set up database backups
- [ ] Configure error monitoring (Sentry, Bugsnag)
- [ ] Enable log rotation
- [ ] Optimize composer autoloader
- [ ] Run `php artisan optimize`

---

## Scalability Considerations

### Current Scale (Personal Use)
- **Users:** 1
- **Assets:** <100
- **Transactions:** <1,000
- **Locations:** <50

**Bottlenecks:** None expected at this scale

### Future Scale (If Needed)
- **Multiple users:** Add multi-tenancy
- **High transaction volume:** Partition transactions table by date
- **Many assets:** Shard by asset type
- **High read load:** Add read replicas

---

## Maintenance

### Regular Tasks
- **Daily:** Check queue workers, review logs
- **Weekly:** Database backup verification
- **Monthly:** Update dependencies, security patches
- **Quarterly:** Review API usage, optimize queries

### Backup Strategy
- **Database:** Daily automated backups
- **Retention:** 30 days
- **Storage:** Off-site (S3, Backblaze)
- **Testing:** Monthly restore test

---

## Future Architecture Enhancements

### Phase 2
- **API Integration:** Auto-import from exchanges
- **WebSocket:** Real-time price updates (Laravel Reverb)
- **Mobile App:** API-first architecture

### Phase 3
- **Microservices:** Separate price service
- **Event Sourcing:** Transaction history
- **CQRS:** Separate read/write models

---

## Summary

This architecture is designed for:
- **Simplicity:** Easy to understand and maintain
- **Performance:** Fast response times with caching
- **Reliability:** Queue system for resilience
- **Extensibility:** Service layer for easy enhancements

**Key Design Decisions:**
1. Service layer for business logic (not in controllers)
2. Event-driven architecture for decoupling
3. Aggressive caching for API responses
4. Queue system for async tasks
5. Component-based UI with Livewire

---

## References

- [Laravel Documentation](https://laravel.com/docs)
- [Livewire Documentation](https://livewire.laravel.com)
- [CoinGecko API Docs](https://www.coingecko.com/en/api/documentation)
- [Alpha Vantage API Docs](https://www.alphavantage.co/documentation/)

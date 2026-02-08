# Coding Rules & Standards

## Core Principles

## General Rules
Remove all flux ui components and use flyonui components instead. npm i -D flyonui@latest
Use HugeIcons for icons SVG. https://hugeicons.com/docs/

### 1. Keep It Simple, Stupid (KISS)
**Rule:** Code should be simple enough for a beginner to understand.

**Why:** Maintainability is more important than clever code. Future you (or AI agents) should be able to understand the code without extensive mental gymnastics.

**Examples:**

❌ **Bad - Over-complicated:**
```php
$value = collect($transactions)->groupBy('asset_id')
    ->map(fn($group) => $group->reduce(fn($carry, $item) => 
        $carry + ($item->type === 'buy' ? $item->quantity : -$item->quantity), 0))
    ->filter(fn($qty) => $qty > 0);
```

✅ **Good - Simple and clear:**
```php
$holdings = [];
foreach ($transactions as $transaction) {
    $assetId = $transaction->asset_id;
    
    if (!isset($holdings[$assetId])) {
        $holdings[$assetId] = 0;
    }
    
    if ($transaction->type === 'buy') {
        $holdings[$assetId] += $transaction->quantity;
    } else {
        $holdings[$assetId] -= $transaction->quantity;
    }
}

$holdings = array_filter($holdings, fn($qty) => $qty > 0);
```

---

### 2. Don't Repeat Yourself (DRY)
**Rule:** If you write the same code twice, extract it into a method, component, or service.

**Why:** Changes should only be made in one place. Duplication leads to bugs and maintenance nightmares.

**Examples:**

❌ **Bad - Repeated logic:**
```php
// In PortfolioDashboard.php
$totalValue = 0;
foreach ($holdings as $holding) {
    $totalValue += $holding->quantity * $holding->current_price;
}

// In AssetPerformance.php
$assetValue = 0;
foreach ($holdings as $holding) {
    $assetValue += $holding->quantity * $holding->current_price;
}
```

✅ **Good - Extract to service:**
```php
// In PortfolioCalculator.php service
public function calculateHoldingValue($holdings)
{
    $total = 0;
    foreach ($holdings as $holding) {
        $total += $holding->quantity * $holding->current_price;
    }
    return $total;
}

// Usage
$totalValue = $this->calculator->calculateHoldingValue($holdings);
```

---

### 3. Component-Based Design
**Rule:** Create reusable UI components. Never duplicate HTML/Blade structures.

**Why:** Consistency across the app. Change once, update everywhere.

#### 3.1 Blade Components for UI Elements

Create components for:
- Cards
- Buttons
- Form inputs
- Select dropdowns
- Tables
- Modals
- Alerts/Toasts

**Examples:**

❌ **Bad - Repeated card HTML:**
```blade
<!-- In dashboard.blade.php -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-bold">Total Value</h3>
    <p class="text-2xl">${{ $totalValue }}</p>
</div>

<!-- In another-view.blade.php -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-bold">Today's Change</h3>
    <p class="text-2xl">${{ $change }}</p>
</div>
```

✅ **Good - Card component:**
```blade
<!-- resources/views/components/card.blade.php -->
<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow p-6']) }}>
    @if(isset($title))
        <h3 class="text-lg font-bold mb-2">{{ $title }}</h3>
    @endif
    {{ $slot }}
</div>

<!-- Usage in views -->
<x-card title="Total Value">
    <p class="text-2xl">${{ $totalValue }}</p>
</x-card>

<x-card title="Today's Change">
    <p class="text-2xl">${{ $change }}</p>
</x-card>
```

#### 3.2 Livewire Components for Functionality

Each distinct feature should be a Livewire component:
- Transaction entry form
- Asset search
- Portfolio summary card
- Performance chart
- Location breakdown

**Structure:**
```
app/Livewire/
├── Portfolio/
│   ├── Dashboard.php
│   ├── AssetList.php
│   └── PerformanceChart.php
├── Transactions/
│   ├── TransactionForm.php
│   └── TransactionList.php
└── Settings/
    └── NotificationPreferences.php
```

#### 3.3 Composability

Components should accept child components:

```blade
<x-card title="Holdings">
    <x-table>
        <x-table-row>
            <x-table-cell>BTC</x-table-cell>
            <x-table-cell>$52,340</x-table-cell>
        </x-table-row>
    </x-table>
</x-card>
```

---

### 4. Use Enums as Classes (Not Database Enums)
**Rule:** Define enums as PHP classes, not database enum types. Reference them in migrations.

**Why:**
- Database enums are hard to modify (require migrations)
- PHP enums are type-safe and IDE-friendly
- Easier to add methods and constants
- Better for testing and refactoring

**Implementation:**

✅ **Create Enum Class:**
```php
// app/Enums/TransactionType.php
namespace App\Enums;

enum TransactionType: string
{
    case BUY = 'buy';
    case SELL = 'sell';
    
    public function label(): string
    {
        return match($this) {
            self::BUY => 'Purchase',
            self::SELL => 'Sale',
        };
    }
    
    public function color(): string
    {
        return match($this) {
            self::BUY => 'green',
            self::SELL => 'red',
        };
    }
}
```

✅ **Use in Migration:**
```php
Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->string('type'); // Store as string, not enum
    // ... other columns
});
```

✅ **Use in Model:**
```php
// app/Models/Transaction.php
use App\Enums\TransactionType;

class Transaction extends Model
{
    protected $casts = [
        'type' => TransactionType::class,
    ];
}
```

✅ **Usage:**
```php
// Create transaction
Transaction::create([
    'type' => TransactionType::BUY,
    'quantity' => 0.5,
]);

// Check type
if ($transaction->type === TransactionType::BUY) {
    // ...
}

// Get label
echo $transaction->type->label(); // "Purchase"
```

**Other Enums to Create:**
```php
// app/Enums/AssetType.php
enum AssetType: string
{
    case CRYPTO = 'crypto';
    case STOCK = 'stock';
    case METAL = 'metal';
}

// app/Enums/LocationType.php
enum LocationType: string
{
    case WALLET = 'wallet';
    case EXCHANGE = 'exchange';
    case BROKER = 'broker';
}

// app/Enums/NotificationChannel.php
enum NotificationChannel: string
{
    case EMAIL = 'email';
    case TELEGRAM = 'telegram';
    case SMS = 'sms';
}

// app/Enums/NotificationFrequency.php
enum NotificationFrequency: string
{
    case REALTIME = 'realtime';
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
}
```

---

### 5. Single Responsibility Principle
**Rule:** Each class/method should do ONE thing well.

**Examples:**

❌ **Bad - Method doing too much:**
```php
public function addTransaction($data)
{
    // Validate
    if (!isset($data['asset_id'])) {
        throw new Exception('Asset required');
    }
    
    // Create transaction
    $transaction = Transaction::create($data);
    
    // Update holdings
    $holding = Holding::where('asset_id', $data['asset_id'])->first();
    $holding->quantity += $data['quantity'];
    $holding->save();
    
    // Fetch new price
    $price = Http::get("https://api.coingecko.com/...")->json();
    
    // Send notification
    Mail::to('user@email.com')->send(new TransactionCreated($transaction));
    
    return $transaction;
}
```

✅ **Good - Separate responsibilities:**
```php
// Controller
public function store(TransactionRequest $request)
{
    $transaction = $this->transactionService->create($request->validated());
    
    return redirect()->route('transactions.index')
        ->with('success', 'Transaction added');
}

// Service
class TransactionService
{
    public function create(array $data): Transaction
    {
        $transaction = Transaction::create($data);
        
        $this->portfolioCalculator->updateHoldings($transaction);
        
        event(new TransactionCreated($transaction));
        
        return $transaction;
    }
}

// Listener
class SendTransactionNotification
{
    public function handle(TransactionCreated $event)
    {
        $this->notificationService->send($event->transaction);
    }
}
```

---

### 6. Naming Conventions

#### 6.1 Variables
- Use descriptive names
- camelCase for variables
- No abbreviations unless universally understood

❌ Bad: `$t`, `$val`, `$qty`  
✅ Good: `$transaction`, `$totalValue`, `$quantity`

#### 6.2 Methods
- Verb-based names
- camelCase

Examples:
- `calculateTotalValue()`
- `fetchCryptoPrices()`
- `updateHoldings()`
- `sendNotification()`

#### 6.3 Classes
- PascalCase
- Singular nouns for models
- Descriptive service names

Examples:
- `Transaction` (model)
- `PortfolioCalculator` (service)
- `FetchCryptoPrices` (job)

#### 6.4 Livewire Components
- Namespace by feature
- Descriptive names

Examples:
- `Portfolio\Dashboard`
- `Transactions\TransactionForm`
- `Settings\NotificationPreferences`

#### 6.5 Blade Components
- Kebab-case for component names
- Descriptive

Examples:
- `<x-card>`
- `<x-button>`
- `<x-form-input>`
- `<x-asset-search>`

---

### 7. Service Layer Pattern
**Rule:** Business logic belongs in services, not controllers or models.

**Structure:**
```
app/Services/
├── PriceService.php          # Fetch prices from APIs
├── PortfolioCalculator.php   # Calculate holdings, P&L
├── TransactionService.php    # Transaction business logic
└── NotificationService.php   # Handle notifications
```

**Example:**
```php
// app/Services/PortfolioCalculator.php
namespace App\Services;

class PortfolioCalculator
{
    public function getTotalValue(): float
    {
        return Holding::sum('current_value');
    }
    
    public function getTodayChange(): array
    {
        $yesterday = $this->getPortfolioValueAt(now()->subDay());
        $today = $this->getTotalValue();
        
        return [
            'amount' => $today - $yesterday,
            'percentage' => (($today - $yesterday) / $yesterday) * 100,
        ];
    }
    
    public function groupByAssetClass(): Collection
    {
        return Holding::with('asset')
            ->get()
            ->groupBy('asset.type')
            ->map(fn($group) => $group->sum('current_value'));
    }
}
```

---

### 8. Avoid Magic Numbers and Strings
**Rule:** Use constants or config values.

❌ **Bad:**
```php
if ($transaction->type === 'buy') {
    // ...
}

Http::get('https://api.coingecko.com/api/v3/simple/price');

Cache::remember('prices', 300, function() {
    // ...
});
```

✅ **Good:**
```php
if ($transaction->type === TransactionType::BUY) {
    // ...
}

Http::get(config('services.coingecko.base_url') . '/simple/price');

Cache::remember('prices', config('cache.ttl.prices'), function() {
    // ...
});
```

**Create config file:**
```php
// config/portfolio.php
return [
    'price_update_interval' => [
        'crypto' => 5, // minutes
        'stocks' => 15,
    ],
    'cache' => [
        'ttl' => [
            'prices' => 300, // 5 minutes in seconds
            'holdings' => 60,
        ],
    ],
];
```

---

### 9. Type Hints and Return Types
**Rule:** Always use type hints and return types.

**Why:** Catch errors early, improve IDE autocomplete, self-documenting code.

❌ **Bad:**
```php
public function calculateValue($holdings)
{
    $total = 0;
    foreach ($holdings as $holding) {
        $total += $holding->value;
    }
    return $total;
}
```

✅ **Good:**
```php
use Illuminate\Support\Collection;

public function calculateValue(Collection $holdings): float
{
    $total = 0;
    foreach ($holdings as $holding) {
        $total += $holding->value;
    }
    return $total;
}
```

---

### 10. Comments and Documentation

#### 10.1 When to Comment
- **Complex logic:** Explain WHY, not what
- **Business rules:** Document domain-specific calculations
- **Workarounds:** Explain temporary solutions
- **Public APIs:** PHPDoc for all public methods

#### 10.2 When NOT to Comment
- **Obvious code:** If code is self-explanatory, no comment needed
- **Redundant comments:** Don't repeat what the code says

❌ **Bad:**
```php
// Loop through transactions
foreach ($transactions as $transaction) {
    // Add quantity to total
    $total += $transaction->quantity;
}
```

✅ **Good:**
```php
// Calculate total quantity across all buy transactions
// Sells are handled separately in realized P&L
foreach ($transactions as $transaction) {
    if ($transaction->type === TransactionType::BUY) {
        $total += $transaction->quantity;
    }
}
```

#### 10.3 PHPDoc Format
```php
/**
 * Calculate the unrealized profit/loss for a holding.
 * 
 * Formula: (Current Price - Average Cost) × Quantity
 *
 * @param Holding $holding The holding to calculate P&L for
 * @return array{amount: float, percentage: float}
 */
public function calculateUnrealizedPnL(Holding $holding): array
{
    $amount = ($holding->current_price - $holding->avg_cost) * $holding->quantity;
    $percentage = (($holding->current_price - $holding->avg_cost) / $holding->avg_cost) * 100;
    
    return [
        'amount' => $amount,
        'percentage' => $percentage,
    ];
}
```

---

### 11. Error Handling

#### 11.1 Use Try-Catch Appropriately
```php
// In Jobs/FetchCryptoPrices.php
public function handle()
{
    try {
        $this->priceService->fetchCryptoPrices();
    } catch (RequestException $e) {
        Log::error('Failed to fetch crypto prices', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        // Retry with backoff
        $this->release(60); // Retry after 1 minute
    }
}
```

#### 11.2 Fail Gracefully
```php
public function getCurrentPrice(Asset $asset): ?float
{
    try {
        return $this->priceService->fetch($asset);
    } catch (Exception $e) {
        Log::warning("Could not fetch price for {$asset->symbol}");
        
        // Return cached price as fallback
        return Cache::get("price.{$asset->id}");
    }
}
```

---

### 12. Database Best Practices

#### 12.1 Always Use Migrations
Never modify database directly in production.

#### 12.2 Index Foreign Keys and Lookup Columns
```php
Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('asset_id')->constrained();
    $table->foreignId('location_id')->constrained();
    $table->string('type');
    $table->datetime('transaction_date');
    
    // Add indexes for queries
    $table->index(['asset_id', 'transaction_date']);
    $table->index('location_id');
    $table->index('type');
});
```

#### 12.3 Use Eloquent Relationships
```php
// In Transaction model
public function asset(): BelongsTo
{
    return $this->belongsTo(Asset::class);
}

public function location(): BelongsTo
{
    return $this->belongsTo(Location::class);
}

// Usage with eager loading
$transactions = Transaction::with(['asset', 'location'])->get();
```

#### 12.4 Avoid N+1 Queries
❌ **Bad:**
```php
foreach ($transactions as $transaction) {
    echo $transaction->asset->name; // N+1 query!
}
```

✅ **Good:**
```php
$transactions = Transaction::with('asset')->get();
foreach ($transactions as $transaction) {
    echo $transaction->asset->name; // No extra query
}
```

---

### 13. Testing Strategy

#### 13.1 Test Calculation Logic
```php
// tests/Unit/PortfolioCalculatorTest.php
public function test_calculates_total_value_correctly()
{
    $holdings = collect([
        (object) ['quantity' => 0.5, 'current_price' => 50000],
        (object) ['quantity' => 2.0, 'current_price' => 3000],
    ]);
    
    $calculator = new PortfolioCalculator();
    $total = $calculator->calculateValue($holdings);
    
    $this->assertEquals(31000, $total); // (0.5 * 50000) + (2.0 * 3000)
}
```

#### 13.2 Test Critical Flows
- Transaction creation
- P&L calculations
- Price updates
- Notification sending

---

### 14. Livewire-Specific Rules

#### 14.1 Keep Components Focused
One component = one feature/view

#### 14.2 Use Public Properties for Reactive Data
```php
class Dashboard extends Component
{
    public float $totalValue;
    public array $holdings;
    
    public function mount()
    {
        $this->loadData();
    }
}
```

#### 14.3 Use Events for Cross-Component Communication
```php
// In TransactionForm component
$this->dispatch('transaction-added');

// In Dashboard component
protected $listeners = ['transaction-added' => 'refreshData'];

public function refreshData()
{
    $this->loadData();
}
```

---

### 15. Git Commit Messages

**Format:**
```
<type>: <subject>

<body>
```

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `refactor`: Code restructuring
- `docs`: Documentation changes
- `test`: Add/update tests
- `chore`: Maintenance tasks

**Examples:**
```
feat: add transaction entry form

Implemented Livewire component for manual transaction entry
with asset search and validation.

fix: correct P&L calculation for partial sells

Fixed bug where selling partial holdings calculated incorrect
cost basis. Now uses weighted average cost method.

refactor: extract portfolio calculations to service

Moved all portfolio calculation logic from controllers to
PortfolioCalculator service for better testability.
```

---

## Checklist for New Code

Before committing, ask yourself:

- [ ] Is this code simple enough for a beginner to understand?
- [ ] Am I repeating any code that should be in a method/component?
- [ ] Are all enums defined as classes (not database enums)?
- [ ] Do all methods have type hints and return types?
- [ ] Are magic numbers/strings replaced with constants?
- [ ] Are UI elements using reusable components?
- [ ] Is business logic in services (not controllers)?
- [ ] Are there any N+1 queries?
- [ ] Have I added appropriate error handling?
- [ ] Is this code tested (or testable)?
- [ ] Are variable/method names descriptive?
- [ ] Have I added comments for complex logic?

---

## Summary

**Remember:** Code is read 10x more than it's written. Optimize for readability and maintainability, not cleverness.

When in doubt:
1. Keep it simple
2. Follow Laravel conventions
3. Extract and reuse
4. Type everything
5. Comment the why, not the what

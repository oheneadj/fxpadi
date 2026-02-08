# App Design Document

This document describes the complete UI/UX design for the Portfolio Tracker application, including all pages, components, layouts, and user interactions.

---

## Design Principles

### Visual Design
- **Clean & Minimal:** Focus on data, not decoration
- **Typography:** Clear hierarchy with readable fonts
- **Color Scheme:** 
  - Primary: Blue (#3B82F6)
  - Success/Gains: Green (#10B981)
  - Error/Losses: Red (#EF4444)
  - Neutral: Gray scale
- **Spacing:** Generous whitespace for readability
- **Responsive:** Works on desktop, tablet, and mobile

### Interaction Design
- **Fast:** Minimal clicks to accomplish tasks
- **Feedback:** Clear confirmation for all actions
- **Forgiving:** Easy undo/edit capabilities
- **Progressive Disclosure:** Show details on demand

---

## Navigation Structure

```
┌─────────────────────────────────────────────────────┐
│  Portfolio Tracker    [Dashboard] [Transactions]    │
│                       [Settings]                     │
└─────────────────────────────────────────────────────┘
```

**Global Navigation Bar:**
- Logo/Brand (left) → Links to Dashboard
- Main Navigation (right):
  - Dashboard
  - Transactions
  - Settings
- Sticky on scroll
- Always visible

---

## Page 1: Dashboard (Main Portfolio View)

### Purpose
Primary landing page showing complete portfolio overview with real-time values.

### Route
`/` or `/dashboard`

### Layout Structure

```
┌─────────────────────────────────────────────────────┐
│                   Navigation Bar                     │
├─────────────────────────────────────────────────────┤
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Total Portfolio Card                         │  │
│  │  [Large value display with change indicator]  │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────┬──────────────────────────┐  │
│  │ By Asset Class   │  By Location             │  │
│  │ [Pie chart/bars] │  [List with values]      │  │
│  └──────────────────┴──────────────────────────┘  │
│                                                       │
│  ┌────────────────────────────────────────────────┐ │
│  │  Top Performers                                 │ │
│  │  [Gainers] | [Losers]                          │ │
│  │  [Asset list with performance metrics]         │ │
│  └────────────────────────────────────────────────┘ │
│                                                       │
│  ┌────────────────────────────────────────────────┐ │
│  │  Current Holdings                               │ │
│  │  [Table: Asset, Quantity, Value, P&L, Actions] │ │
│  └────────────────────────────────────────────────┘ │
│                                                       │
└─────────────────────────────────────────────────────┘
```

### Components

#### 1. Total Portfolio Card
**Location:** Top, full width, prominent

**Content:**
```
┌────────────────────────────────────────────┐
│  💰 Total Portfolio                        │
│                                            │
│  $45,332.15                               │
│  ↗ +$1,234.50 (+2.80%)                   │
│  Today                                     │
│                                            │
│  Last updated: 2 minutes ago              │
└────────────────────────────────────────────┘
```

**Elements:**
- **Large Value Display:** Total portfolio in USD (48px font)
- **Change Indicator:** 
  - Green with ↗ arrow for positive
  - Red with ↘ arrow for negative
  - Shows dollar amount and percentage
- **Time Period Label:** "Today", "24h", etc.
- **Last Updated:** Timestamp of last price update
- **Auto-refresh:** Updates every 30 seconds (subtle)

**Actions:**
- None (display only)
- Live updates via Livewire

---

#### 2. Asset Class Breakdown Card
**Location:** Left column, below total portfolio

**Content:**
```
┌──────────────────────────────────┐
│  By Asset Class                  │
├──────────────────────────────────┤
│                                  │
│  [Pie Chart or Bar Chart]        │
│                                  │
│  🪙 Crypto      $30,000 (66%)   │
│  📈 Stocks      $12,000 (26%)   │
│  🥇 Metals      $3,332  (8%)    │
│                                  │
└──────────────────────────────────┘
```

**Elements:**
- **Visual Chart:** Pie or donut chart showing distribution
- **Asset Class List:**
  - Icon for each type
  - Class name
  - Dollar value
  - Percentage of total
- **Color Coding:** Different color per asset class

**Actions:**
- Click asset class → Filter holdings table below
- Hover → Highlight in chart

---

#### 3. Location Breakdown Card
**Location:** Right column, next to asset class

**Content:**
```
┌──────────────────────────────────┐
│  By Location                     │
├──────────────────────────────────┤
│  📍 Binance         $15,000     │
│  📍 MetaMask        $7,250      │
│  📍 Trust Wallet    $8,120      │
│  📍 Coinbase        $6,500      │
│  📍 Robinhood       $8,462      │
│                                  │
│  [+ View All Locations]          │
└──────────────────────────────────┘
```

**Elements:**
- **Location List:**
  - Location icon (wallet/exchange)
  - Location name
  - Total value at that location
- **View All Link:** If more than 5 locations

**Actions:**
- Click location → Filter holdings table by location
- Click "View All" → Navigate to Location Management page

---

#### 4. Top Performers Card
**Location:** Full width, middle section

**Content:**
```
┌─────────────────────────────────────────────────┐
│  Top Performers                                  │
│  [Gainers] | [Losers]                           │
├─────────────────────────────────────────────────┤
│  Asset      Price      24h Change    Your P&L   │
│  ─────────────────────────────────────────────  │
│  BTC      $52,340    ↗ +5.2%      +$520 (10%)  │
│  ETH      $3,120     ↗ +3.1%      +$185 (6%)   │
│  SOL      $145       ↗ +2.8%      +$95 (4%)    │
│                                                  │
└─────────────────────────────────────────────────┘
```

**Elements:**
- **Tab Switcher:** Toggle between Gainers and Losers
- **Performance Table:**
  - Asset symbol/name
  - Current price
  - 24h price change (with arrow)
  - Your unrealized P&L for this asset
- **Limited to 5:** Show top 5 only
- **Color Coding:** Green for gains, red for losses

**Actions:**
- Click tab → Switch between gainers/losers
- Click asset row → Navigate to Asset Detail page

---

#### 5. Current Holdings Table
**Location:** Full width, bottom section

**Content:**
```
┌──────────────────────────────────────────────────────────────────────────┐
│  Current Holdings                                      [+ Add Transaction] │
├──────────────────────────────────────────────────────────────────────────┤
│  Asset   | Qty      | Avg Cost  | Current   | Value    | P&L      | Actions│
│  ─────────────────────────────────────────────────────────────────────── │
│  BTC     | 0.5      | $40,000   | $52,340   | $26,170  | +$6,170  | ⋮    │
│           @Binance (0.3), @MetaMask (0.15), @Trust (0.05)               │
│  ─────────────────────────────────────────────────────────────────────── │
│  ETH     | 2.3      | $2,500    | $3,120    | $7,176   | +$1,426  | ⋮    │
│           @MetaMask (2.3)                                                 │
│  ─────────────────────────────────────────────────────────────────────── │
│  AAPL    | 50       | $145      | $169      | $8,450   | +$1,200  | ⋮    │
│           @Robinhood (50)                                                 │
│  ─────────────────────────────────────────────────────────────────────── │
│                                                                            │
│  Showing 3 of 15 holdings                               [View All]        │
└──────────────────────────────────────────────────────────────────────────┘
```

**Elements:**
- **Header with Action Button:** "+ Add Transaction" button (primary CTA)
- **Data Table:**
  - Asset symbol/name
  - Total quantity held
  - Average cost basis
  - Current price
  - Total value
  - Unrealized P&L (colored)
  - Actions menu (⋮)
- **Location Breakdown:** Sub-row showing where asset is held
- **Pagination/Load More:** If many holdings
- **Sorting:** Click column headers to sort

**Actions:**
- Click "+ Add Transaction" → Navigate to Transaction Entry page
- Click asset row → Navigate to Asset Detail page
- Click actions menu (⋮) → Dropdown with:
  - View Details
  - Add Transaction (buy/sell this asset)
  - Set Price Alert
- Click location in sub-row → Filter by that location

---

### Page Actions Summary
1. View real-time portfolio value
2. Monitor 24-hour performance
3. See asset class distribution
4. See location distribution
5. Identify top gainers/losers
6. View all current holdings
7. Navigate to add transaction
8. Navigate to asset details
9. Filter holdings by asset class or location
10. Auto-refresh data (background)

---

## Page 2: Transaction List

### Purpose
View complete transaction history with filtering and search capabilities.

### Route
`/transactions`

### Layout Structure

```
┌─────────────────────────────────────────────────────┐
│                   Navigation Bar                     │
├─────────────────────────────────────────────────────┤
│                                                       │
│  Transactions                    [+ Add Transaction] │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Filters & Search                             │  │
│  │  [Search] [Asset] [Location] [Type] [Date]   │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Transaction History Table                    │  │
│  │  [Date, Asset, Type, Qty, Price, Total, ...]  │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  [Pagination]                                        │
│                                                       │
└─────────────────────────────────────────────────────┘
```

### Components

#### 1. Page Header
**Location:** Top

**Content:**
```
┌────────────────────────────────────────────┐
│  Transactions        [+ Add Transaction]   │
└────────────────────────────────────────────┘
```

**Elements:**
- **Page Title:** "Transactions"
- **Primary Action Button:** "+ Add Transaction" (blue, prominent)

**Actions:**
- Click button → Navigate to Transaction Entry page

---

#### 2. Filter & Search Bar
**Location:** Below header

**Content:**
```
┌─────────────────────────────────────────────────────────┐
│  🔍 [Search transactions...]                            │
│                                                          │
│  [All Assets ▼]  [All Locations ▼]  [All Types ▼]      │
│  [Date Range: All Time ▼]             [Export CSV]     │
└─────────────────────────────────────────────────────────┘
```

**Elements:**
- **Search Input:** Free text search (asset name, notes)
- **Asset Filter:** Dropdown of all assets
- **Location Filter:** Dropdown of all locations
- **Type Filter:** Buy, Sell, or All
- **Date Range Filter:** Preset ranges (This Month, Last 3 Months, etc.) or custom
- **Export Button:** Export filtered results to CSV

**Actions:**
- Type in search → Filter results in real-time
- Select filter → Update table
- Click "Export CSV" → Download transaction data

---

#### 3. Transaction History Table
**Location:** Main content area

**Content:**
```
┌────────────────────────────────────────────────────────────────────────────┐
│  Date       │ Asset  │ Type │ Quantity  │ Price    │ Total     │ Location  │ Actions │
│  ─────────────────────────────────────────────────────────────────────────│
│  Feb 5, 2026│ BTC    │ BUY  │ 0.5      │ $50,000  │ $25,000   │ Binance   │ ⋮      │
│  Feb 3, 2026│ ETH    │ BUY  │ 2.0      │ $3,000   │ $6,000    │ MetaMask  │ ⋮      │
│  Feb 1, 2026│ AAPL   │ BUY  │ 50       │ $145     │ $7,250    │ Robinhood │ ⋮      │
│  Jan 28,2026│ SOL    │ SELL │ 10       │ $140     │ $1,400    │ Phantom   │ ⋮      │
│  Jan 25,2026│ BTC    │ BUY  │ 0.25     │ $48,000  │ $12,000   │ Coinbase  │ ⋮      │
│  ─────────────────────────────────────────────────────────────────────────│
│                                                                              │
│  Showing 5 of 127 transactions                           [1] 2 3 4 ... 26  │
└────────────────────────────────────────────────────────────────────────────┘
```

**Elements:**
- **Table Columns:**
  - Date (sortable)
  - Asset symbol
  - Transaction type (BUY in green badge, SELL in red badge)
  - Quantity
  - Price per unit
  - Total cost/proceeds
  - Location
  - Actions menu
- **Type Badges:**
  - BUY: Green background
  - SELL: Red background
- **Sorting:** Click column header to sort
- **Pagination:** Page numbers at bottom

**Actions:**
- Click column header → Sort by that column
- Click row → Expand to show details (fees, notes)
- Click actions menu (⋮) → Dropdown:
  - View Details
  - Edit Transaction
  - Delete Transaction (with confirmation)
- Click page number → Load that page

---

#### 4. Transaction Detail Modal (Expanded Row)
**Triggers:** Click on transaction row

**Content:**
```
┌────────────────────────────────────────────┐
│  Transaction Details            [✕ Close] │
├────────────────────────────────────────────┤
│  Type: BUY                                 │
│  Asset: Bitcoin (BTC)                      │
│  Location: Binance                         │
│  Quantity: 0.5 BTC                        │
│  Price per Unit: $50,000                  │
│  Total Cost: $25,000                      │
│  Fee: $10.50                              │
│  Date: Feb 5, 2026 14:30                  │
│  Notes: DCA purchase                      │
│                                            │
│  [Edit] [Delete]                          │
└────────────────────────────────────────────┘
```

**Elements:**
- **All Transaction Fields:** Complete details
- **Action Buttons:** Edit, Delete

**Actions:**
- Click "Edit" → Navigate to Edit Transaction page
- Click "Delete" → Confirm, then delete and refresh list
- Click "✕" or outside modal → Close

---

### Page Actions Summary
1. View all transactions
2. Search transactions by text
3. Filter by asset, location, type, or date
4. Sort by any column
5. View transaction details
6. Edit transaction
7. Delete transaction
8. Export filtered transactions to CSV
9. Add new transaction (via button)
10. Navigate between pages

---

## Page 3: Transaction Entry (Add/Edit)

### Purpose
Form to manually enter buy or sell transactions.

### Routes
- Add: `/transactions/create`
- Edit: `/transactions/{id}/edit`

### Layout Structure

```
┌─────────────────────────────────────────────────────┐
│                   Navigation Bar                     │
├─────────────────────────────────────────────────────┤
│                                                       │
│  Add Transaction                         [Cancel]    │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │                                               │  │
│  │  Transaction Entry Form                      │  │
│  │  [All input fields]                          │  │
│  │                                               │  │
│  │  [Save Transaction]                          │  │
│  │                                               │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
└─────────────────────────────────────────────────────┘
```

### Components

#### 1. Form Card
**Location:** Center of page, card layout

**Content:**
```
┌────────────────────────────────────────────────────┐
│  Add Transaction                      [Cancel]     │
├────────────────────────────────────────────────────┤
│                                                     │
│  Transaction Type *                                │
│  ( ) Buy  ( ) Sell                                 │
│                                                     │
│  Asset *                                           │
│  [Search for asset...              ▼]             │
│  → Showing: Bitcoin (BTC)                          │
│                                                     │
│  Location *                                        │
│  [Select wallet or exchange...     ▼]             │
│  → Selected: Binance                               │
│                                                     │
│  Quantity *                                        │
│  [0.5                              ] BTC           │
│                                                     │
│  Price per Unit *                                  │
│  [50000                            ] USD           │
│                                                     │
│  Total Cost                                        │
│  [$25,000.00                       ]               │
│  (Auto-calculated from quantity × price)           │
│                                                     │
│  Fee (Optional)                                    │
│  [10.50                            ] USD           │
│                                                     │
│  Transaction Date *                                │
│  [02/05/2026                       ] 📅           │
│                                                     │
│  Notes (Optional)                                  │
│  [Enter any notes about this transaction...    ]   │
│  [                                              ]   │
│                                                     │
│  ────────────────────────────────────────────────  │
│                                                     │
│           [Cancel]  [Save Transaction]             │
│                                                     │
└────────────────────────────────────────────────────┘
```

**Elements:**

**1. Transaction Type (Radio Buttons):**
- Buy (default selected)
- Sell
- Changes label on save button

**2. Asset Search/Select:**
- **Type:** Autocomplete dropdown
- **Search:** Type to filter assets
- **Display:** Shows symbol and name
- **New Asset:** Option to add if not found
- **Required field**

**3. Location Select:**
- **Type:** Dropdown
- **Options:** All user's locations
- **Grouped:** By type (Wallets, Exchanges, Brokers)
- **New Location:** Option to add if not found
- **Required field**

**4. Quantity Input:**
- **Type:** Number input (decimal)
- **Validation:** Must be > 0
- **Precision:** Up to 8 decimal places
- **Unit Label:** Shows asset symbol (e.g., "BTC")
- **Required field**

**5. Price per Unit:**
- **Type:** Number input (decimal)
- **Validation:** Must be > 0
- **Current Price Button:** "Use Current Price" to auto-fill
- **Unit Label:** Shows "USD" (or selected currency)
- **Required field**

**6. Total Cost:**
- **Type:** Calculated field (read-only or editable)
- **Calculation:** Quantity × Price per Unit
- **Auto-update:** Updates as you type quantity/price
- **Can Override:** Click to manually enter if needed

**7. Fee Input:**
- **Type:** Number input (decimal)
- **Optional field**
- **Default:** 0

**8. Transaction Date:**
- **Type:** Date picker
- **Default:** Current date/time
- **Validation:** Cannot be future date
- **Time Component:** Optional time selection
- **Required field**

**9. Notes:**
- **Type:** Textarea
- **Optional field**
- **Max Length:** 500 characters
- **Use Cases:** DCA reminder, source of funds, etc.

**10. Action Buttons:**
- **Cancel:** Go back without saving
- **Save Transaction:** Validate and save
  - Label changes based on type: "Buy [Asset]" or "Sell [Asset]"

---

### Form Behaviors

#### Real-Time Validation
- **Inline Errors:** Show below each field
- **Red Borders:** Invalid fields highlighted
- **Success Indicators:** Green checkmark for valid fields

#### Smart Defaults
- Transaction Type: "Buy" selected
- Date: Today's date
- Price: Option to fetch current price

#### Auto-Calculation
- Total = Quantity × Price per Unit
- Updates in real-time as user types

#### Asset Search Behavior
```
User types: "bit"
Dropdown shows:
  Bitcoin (BTC)
  Bitcoin Cash (BCH)
  Bitconnect (BCC)
  
User types: "eth"
Dropdown shows:
  Ethereum (ETH)
  Ethereum Classic (ETC)
```

#### Location Grouping
```
Dropdown options:
  Wallets
    ├─ MetaMask (Ethereum)
    ├─ Trust Wallet (Multi-chain)
    └─ Phantom (Solana)
  
  Exchanges
    ├─ Binance
    ├─ Coinbase
    └─ Kraken
  
  Brokers
    ├─ Robinhood
    └─ E*TRADE
    
  [+ Add New Location]
```

---

### Form Validation Rules

**Client-Side (Livewire):**
- All required fields filled
- Quantity > 0
- Price > 0
- Date not in future
- For SELL: Quantity ≤ Available quantity

**Server-Side (TransactionRequest):**
- Asset exists in database
- Location exists in database
- Valid enum values
- Numeric fields are numeric
- Date is valid date

---

### Success/Error Handling

#### On Success:
1. Save transaction to database
2. Recalculate holdings
3. Show toast notification: "Transaction added successfully"
4. Redirect to:
   - Transaction List page, OR
   - Stay on form (cleared) with option to add another

#### On Error:
1. Show error messages inline
2. Keep form data intact
3. Focus first error field
4. Toast notification: "Please fix errors below"

---

### Page Actions Summary
1. Select transaction type (buy/sell)
2. Search and select asset
3. Select location
4. Enter quantity
5. Enter or fetch current price
6. Auto-calculate total
7. Enter optional fee
8. Select date
9. Add optional notes
10. Save transaction
11. Cancel and go back
12. Add new asset (if not found)
13. Add new location (if not found)

---

## Page 4: Asset Detail Page

### Purpose
Detailed view of a single asset showing all holdings, transactions, and performance.

### Route
`/assets/{id}`

### Layout Structure

```
┌─────────────────────────────────────────────────────┐
│                   Navigation Bar                     │
├─────────────────────────────────────────────────────┤
│                                                       │
│  ← Back to Dashboard                                 │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Asset Header Card                            │  │
│  │  [Bitcoin (BTC) - Price, Change]             │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────┬──────────────────────────┐  │
│  │ Your Holdings    │  Performance             │  │
│  │ [Qty, Value, P&L]│  [Charts & Metrics]      │  │
│  └──────────────────┴──────────────────────────┘  │
│                                                       │
│  ┌────────────────────────────────────────────────┐ │
│  │  Holdings by Location                          │ │
│  │  [Table showing where asset is held]           │ │
│  └────────────────────────────────────────────────┘ │
│                                                       │
│  ┌────────────────────────────────────────────────┐ │
│  │  Transaction History for this Asset            │ │
│  │  [Table of all transactions]                   │ │
│  └────────────────────────────────────────────────┘ │
│                                                       │
└─────────────────────────────────────────────────────┘
```

### Components

#### 1. Asset Header Card
**Location:** Top, full width

**Content:**
```
┌────────────────────────────────────────────────────┐
│  Bitcoin (BTC)                    [+ Add Transaction│
│                                    [Set Alert]      │
│  Current Price: $52,340.00                         │
│  ↗ +$2,450 (+4.9%) • 24h                          │
│                                                     │
│  High: $53,120  |  Low: $49,890  |  24h Vol: 2.3B │
└────────────────────────────────────────────────────┘
```

**Elements:**
- **Asset Name & Symbol:** Large, prominent
- **Current Price:** Real-time price
- **24h Change:** With arrow and percentage
- **Price Metrics:** High, low, volume
- **Action Buttons:**
  - "+ Add Transaction" → Quick buy/sell
  - "Set Alert" → Create price alert

**Actions:**
- Click "+ Add Transaction" → Open transaction form (pre-filled with this asset)
- Click "Set Alert" → Open price alert modal

---

#### 2. Holdings Summary Card
**Location:** Left column

**Content:**
```
┌──────────────────────────────────┐
│  Your Holdings                   │
├──────────────────────────────────┤
│  Total Quantity: 0.75 BTC       │
│  Average Cost: $44,000          │
│  Total Invested: $33,000        │
│                                  │
│  Current Value: $39,255         │
│  Unrealized P&L:                │
│  +$6,255 (+18.95%)              │
│                                  │
│  First Purchase: Jan 15, 2025   │
│  Last Transaction: Feb 5, 2026  │
└──────────────────────────────────┘
```

**Elements:**
- **Quantity Metrics:**
  - Total quantity held
  - Average cost basis
  - Total amount invested
- **Value Metrics:**
  - Current market value
  - Unrealized P&L (colored)
- **Timeline:**
  - First purchase date
  - Last transaction date

**Actions:**
- Display only (no interactions)

---

#### 3. Performance Card
**Location:** Right column

**Content:**
```
┌──────────────────────────────────┐
│  Performance                     │
├──────────────────────────────────┤
│  [7d] [30d] [90d] [1y] [All]   │
│                                  │
│  [Line chart showing price       │
│   over selected time period]     │
│                                  │
│  Period Change: +12.5%          │
│  Best Day: +8.2% (Jan 23)       │
│  Worst Day: -6.1% (Feb 1)       │
└──────────────────────────────────┘
```

**Elements:**
- **Time Period Selector:** Tabs for different ranges
- **Price Chart:** Interactive line chart
- **Performance Metrics:**
  - Total change for period
  - Best single day
  - Worst single day

**Actions:**
- Click time period tab → Update chart
- Hover over chart → Show price at that point

---

#### 4. Holdings by Location Table
**Location:** Middle section, full width

**Content:**
```
┌────────────────────────────────────────────────────┐
│  Holdings by Location                              │
├────────────────────────────────────────────────────┤
│  Location      │ Quantity  │ Avg Cost │ Value     │
│  ─────────────────────────────────────────────────│
│  Binance       │ 0.5 BTC   │ $45,000  │ $26,170  │
│  MetaMask      │ 0.15 BTC  │ $42,000  │ $7,851   │
│  Trust Wallet  │ 0.1 BTC   │ $40,000  │ $5,234   │
│  ─────────────────────────────────────────────────│
│  Total         │ 0.75 BTC  │ $44,000  │ $39,255  │
└────────────────────────────────────────────────────┘
```

**Elements:**
- **Location Breakdown:**
  - Location name
  - Quantity at each location
  - Average cost for that location
  - Current value
- **Total Row:** Aggregated totals

**Actions:**
- Click location name → Filter dashboard by location
- Display only (informational)

---

#### 5. Transaction History Table
**Location:** Bottom section, full width

**Content:**
```
┌────────────────────────────────────────────────────────────┐
│  Transaction History                                        │
├────────────────────────────────────────────────────────────┤
│  Date       │ Type │ Qty    │ Price    │ Total   │ Location│
│  ─────────────────────────────────────────────────────────│
│  Feb 5      │ BUY  │ 0.25   │ $50,000  │ $12,500 │ Binance│
│  Jan 28     │ SELL │ 0.1    │ $48,000  │ $4,800  │ Coinbase│
│  Jan 15     │ BUY  │ 0.3    │ $45,000  │ $13,500 │ MetaMask│
│  Jan 10     │ BUY  │ 0.3    │ $42,000  │ $12,600 │ Binance│
│  ─────────────────────────────────────────────────────────│
│                                                              │
│  Showing 4 transactions                          [View All] │
└────────────────────────────────────────────────────────────┘
```

**Elements:**
- **Filtered Transaction List:**
  - Only shows transactions for this asset
  - Same columns as main transaction list
  - Limited to recent 10 (or expandable)

**Actions:**
- Click row → View transaction details
- Click "View All" → Navigate to Transactions page (filtered)

---

### Page Actions Summary
1. View comprehensive asset information
2. See real-time price and 24h change
3. View total holdings across all locations
4. See unrealized P&L
5. View price chart for different time periods
6. See holdings breakdown by location
7. View all transactions for this asset
8. Add new transaction for this asset
9. Set price alert
10. Navigate back to dashboard

---

## Page 5: Location Management

### Purpose
Manage all wallets, exchanges, and brokers where assets are held.

### Route
`/locations` or `/settings/locations`

### Layout Structure

```
┌─────────────────────────────────────────────────────┐
│                   Navigation Bar                     │
├─────────────────────────────────────────────────────┤
│                                                       │
│  Locations                          [+ Add Location] │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Wallets                                      │  │
│  │  [List of wallet locations]                  │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Exchanges                                    │  │
│  │  [List of exchange locations]                │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Brokers                                      │  │
│  │  [List of broker locations]                  │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
└─────────────────────────────────────────────────────┘
```

### Components

#### 1. Location Cards (Grouped by Type)

**Wallets Section:**
```
┌────────────────────────────────────────────────────┐
│  💼 Wallets                                        │
├────────────────────────────────────────────────────┤
│                                                     │
│  ┌──────────────────────────────────────────┐    │
│  │  MetaMask - Main                          │    │
│  │  Ethereum Network                         │    │
│  │  0x742d...35aE                           │    │
│  │                                           │    │
│  │  Total Value: $7,250                     │    │
│  │  3 Assets: ETH, USDC, UNI                │    │
│  │                                           │    │
│  │  [Edit] [Delete] [View Holdings]         │    │
│  └──────────────────────────────────────────┘    │
│                                                     │
│  ┌──────────────────────────────────────────┐    │
│  │  Trust Wallet                             │    │
│  │  Multi-chain (BSC, ETH, SOL)             │    │
│  │                                           │    │
│  │  Total Value: $8,120                     │    │
│  │  5 Assets: BNB, ETH, SOL, CAKE, DOT      │    │
│  │                                           │    │
│  │  [Edit] [Delete] [View Holdings]         │    │
│  └──────────────────────────────────────────┘    │
│                                                     │
└────────────────────────────────────────────────────┘
```

**Each Location Card Shows:**
- Location name
- Type/network information
- Wallet address (truncated)
- Total value of assets at this location
- Number of different assets
- Action buttons

**Actions:**
- Click "Edit" → Open edit modal
- Click "Delete" → Confirm, then delete
- Click "View Holdings" → Filter dashboard by this location
- Click card → Expand to show all assets

---

#### 2. Add/Edit Location Modal

**Triggered by:** "+ Add Location" button or "Edit" on card

**Content:**
```
┌────────────────────────────────────────────┐
│  Add Location                  [✕ Close]  │
├────────────────────────────────────────────┤
│                                             │
│  Location Name *                           │
│  [MetaMask - Main               ]         │
│                                             │
│  Type *                                    │
│  ( ) Wallet  ( ) Exchange  ( ) Broker     │
│                                             │
│  Network (for wallets)                     │
│  [Ethereum ▼]                             │
│                                             │
│  Wallet Address (optional)                 │
│  [0x742d35a...                ]           │
│                                             │
│  Notes (optional)                          │
│  [Main wallet for DeFi...      ]          │
│  [                              ]          │
│                                             │
│  ────────────────────────────────────────  │
│                                             │
│         [Cancel]  [Save Location]          │
│                                             │
└────────────────────────────────────────────┘
```

**Elements:**
- **Name Input:** User-friendly name
- **Type Selection:** Radio buttons
- **Network Dropdown:** Only shown if "Wallet" selected
- **Wallet Address:** Optional reference field
- **Notes:** Free text for additional info

**Actions:**
- Select type → Show/hide relevant fields
- Click "Save" → Validate and save
- Click "Cancel" → Close without saving

---

### Page Actions Summary
1. View all locations grouped by type
2. See total value per location
3. Add new location
4. Edit existing location
5. Delete location (with confirmation)
6. View holdings at specific location
7. See which assets are at each location

---

## Page 6: Settings - Notifications

### Purpose
Configure notification preferences and channels.

### Route
`/settings` or `/settings/notifications`

### Layout Structure

```
┌─────────────────────────────────────────────────────┐
│                   Navigation Bar                     │
├─────────────────────────────────────────────────────┤
│                                                       │
│  Settings                                            │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Notification Channels                        │  │
│  │  [Email, Telegram, SMS configuration]        │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Daily Digest                                 │  │
│  │  [Enable/disable, schedule, channels]        │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Weekly Summary                               │  │
│  │  [Enable/disable, schedule, channels]        │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Price Alerts                                 │  │
│  │  [Real-time notification settings]           │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
└─────────────────────────────────────────────────────┘
```

### Components

#### 1. Notification Channels Card

**Content:**
```
┌────────────────────────────────────────────────────┐
│  📬 Notification Channels                          │
├────────────────────────────────────────────────────┤
│                                                     │
│  ✅ Email                               [Test]    │
│     your.email@example.com                         │
│     Status: Active                                 │
│                                                     │
│  ✅ Telegram                            [Test]    │
│     Chat ID: 123456789                            │
│     Status: Connected                              │
│     [Update Settings]                              │
│                                                     │
│  ❌ SMS                                 [Setup]    │
│     Not configured                                 │
│     [Configure Twilio]                            │
│                                                     │
└────────────────────────────────────────────────────┘
```

**Elements:**
- **Channel Status:** Checkmark or X
- **Configuration Details:** Email address, chat ID, phone
- **Test Button:** Send test notification
- **Setup/Update Links:** Configure each channel

**Actions:**
- Click "Test" → Send test notification to that channel
- Click "Update Settings" → Edit channel configuration
- Click "Setup" → Configure new channel

---

#### 2. Daily Digest Card

**Content:**
```
┌────────────────────────────────────────────────────┐
│  ☀️ Daily Digest                                   │
├────────────────────────────────────────────────────┤
│                                                     │
│  [✓] Enable daily portfolio summary               │
│                                                     │
│  Delivery Time                                     │
│  [08:00] [AM ▼]                                   │
│                                                     │
│  Send Via                                          │
│  [✓] Email                                        │
│  [✓] Telegram                                     │
│  [ ] SMS                                          │
│                                                     │
│  Preview Content:                                  │
│  • Total portfolio value                          │
│  • 24h change                                     │
│  • Top gainers/losers                             │
│  • Market overview                                │
│                                                     │
│  [Save Changes]                                    │
│                                                     │
└────────────────────────────────────────────────────┘
```

**Elements:**
- **Enable Toggle:** Checkbox to enable/disable
- **Time Picker:** Select delivery time
- **Channel Checkboxes:** Choose delivery methods
- **Preview:** What's included in the digest
- **Save Button:** Apply changes

**Actions:**
- Toggle checkbox → Enable/disable digest
- Change time → Update delivery schedule
- Toggle channels → Select where to send
- Click "Save" → Apply settings

---

#### 3. Weekly Summary Card

**Content:**
```
┌────────────────────────────────────────────────────┐
│  📊 Weekly Summary                                 │
├────────────────────────────────────────────────────┤
│                                                     │
│  [✓] Enable weekly portfolio report               │
│                                                     │
│  Delivery Schedule                                 │
│  Every [Sunday ▼] at [18:00] [PM ▼]              │
│                                                     │
│  Send Via                                          │
│  [✓] Email                                        │
│  [ ] Telegram                                     │
│  [ ] SMS                                          │
│                                                     │
│  Preview Content:                                  │
│  • Week performance summary                       │
│  • Portfolio health metrics                       │
│  • Realized P&L                                   │
│  • Asset allocation changes                       │
│                                                     │
│  [Save Changes]                                    │
│                                                     │
└────────────────────────────────────────────────────┘
```

**Elements:**
- Similar to Daily Digest
- Day of week selector
- Time picker

**Actions:**
- Same as Daily Digest card

---

#### 4. Price Alerts Card

**Content:**
```
┌────────────────────────────────────────────────────┐
│  🔔 Price Alerts                                   │
├────────────────────────────────────────────────────┤
│                                                     │
│  [✓] Enable real-time price alerts                │
│                                                     │
│  Send Via                                          │
│  [ ] Email                                        │
│  [✓] Telegram (recommended for real-time)         │
│  [ ] SMS                                          │
│                                                     │
│  Quiet Hours                                       │
│  [✓] No notifications between                     │
│      [22:00] and [07:00]                          │
│                                                     │
│  [Manage Individual Alerts]                       │
│                                                     │
│  [Save Changes]                                    │
│                                                     │
└────────────────────────────────────────────────────┘
```

**Elements:**
- **Enable Toggle:** Master switch for all alerts
- **Channel Selection:** Where to send alerts
- **Quiet Hours:** Time range to suppress notifications
- **Manage Link:** Go to Price Alerts page

**Actions:**
- Toggle enable → Turn all alerts on/off
- Select channels → Choose notification method
- Set quiet hours → Define silence period
- Click "Manage Individual Alerts" → Navigate to Price Alerts page

---

### Page Actions Summary
1. View status of all notification channels
2. Test each notification channel
3. Configure email, Telegram, SMS
4. Enable/disable daily digest
5. Set daily digest delivery time
6. Choose channels for daily digest
7. Enable/disable weekly summary
8. Set weekly summary schedule
9. Configure price alert preferences
10. Set quiet hours for notifications
11. Navigate to manage individual price alerts

---

## Page 7: Price Alerts

### Purpose
Create and manage price alerts for specific assets.

### Route
`/alerts` or `/settings/alerts`

### Layout Structure

```
┌─────────────────────────────────────────────────────┐
│                   Navigation Bar                     │
├─────────────────────────────────────────────────────┤
│                                                       │
│  Price Alerts                        [+ Create Alert]│
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Active Alerts                                │  │
│  │  [List of active price alerts]               │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
│  ┌──────────────────────────────────────────────┐  │
│  │  Triggered Alerts (History)                  │  │
│  │  [List of recently triggered alerts]         │  │
│  └──────────────────────────────────────────────┘  │
│                                                       │
└─────────────────────────────────────────────────────┘
```

### Components

#### 1. Active Alerts List

**Content:**
```
┌────────────────────────────────────────────────────────┐
│  Active Alerts                         [+ Create Alert]│
├────────────────────────────────────────────────────────┤
│                                                         │
│  ┌──────────────────────────────────────────────┐    │
│  │  🔔 BTC above $55,000                        │    │
│  │  Current: $52,340 | Target: $55,000         │    │
│  │  Progress: ████████░░ 95%                    │    │
│  │  Created: Feb 3, 2026                        │    │
│  │  [✓ Enabled]  [Edit]  [Delete]              │    │
│  └──────────────────────────────────────────────┘    │
│                                                         │
│  ┌──────────────────────────────────────────────┐    │
│  │  🔔 ETH below $2,800                         │    │
│  │  Current: $3,120 | Target: $2,800           │    │
│  │  Progress: ████░░░░░░ 40%                    │    │
│  │  Created: Jan 28, 2026                       │    │
│  │  [✓ Enabled]  [Edit]  [Delete]              │    │
│  └──────────────────────────────────────────────┘    │
│                                                         │
│  ┌──────────────────────────────────────────────┐    │
│  │  🔔 AAPL +10% change                         │    │
│  │  Current: $169 | Watch for 10% move         │    │
│  │  Last checked: 5 minutes ago                 │    │
│  │  [✓ Enabled]  [Edit]  [Delete]              │    │
│  └──────────────────────────────────────────────┘    │
│                                                         │
└────────────────────────────────────────────────────────┘
```

**Each Alert Card Shows:**
- Asset and condition
- Current vs target value
- Visual progress bar (how close to trigger)
- Creation date
- Enable/disable toggle
- Edit and delete buttons

**Actions:**
- Toggle "Enabled" → Activate/deactivate alert
- Click "Edit" → Open edit modal
- Click "Delete" → Confirm and delete
- Click card → Expand to see more details

---

#### 2. Create/Edit Alert Modal

**Content:**
```
┌────────────────────────────────────────────┐
│  Create Price Alert            [✕ Close]  │
├────────────────────────────────────────────┤
│                                             │
│  Asset *                                   │
│  [Search for asset...          ▼]         │
│  → Selected: Bitcoin (BTC)                 │
│  → Current Price: $52,340                  │
│                                             │
│  Alert Type *                              │
│  ( ) Price goes above                      │
│  ( ) Price goes below                      │
│  ( ) Price changes by %                    │
│                                             │
│  Target Value *                            │
│  [55000                        ] USD       │
│                                             │
│  Notify me via:                            │
│  [✓] Email                                │
│  [✓] Telegram                             │
│  [ ] SMS                                   │
│                                             │
│  Alert Frequency                           │
│  ( ) Once (disable after trigger)          │
│  ( ) Repeating (notify every time)         │
│                                             │
│  [✓] Enabled                              │
│                                             │
│  ────────────────────────────────────────  │
│                                             │
│         [Cancel]  [Create Alert]           │
│                                             │
└────────────────────────────────────────────┘
```

**Elements:**
- **Asset Search:** Autocomplete to select asset
- **Current Price Display:** Shows current price for reference
- **Alert Type:** Radio buttons for condition
- **Target Value:** Numeric input
- **Notification Channels:** Checkboxes
- **Frequency:** One-time or repeating
- **Enabled Toggle:** Start active or inactive

**Actions:**
- Select asset → Show current price
- Choose alert type → Adjust input label
- Enter target → Validate against current price
- Select channels → Choose notification methods
- Click "Create" → Validate and save

---

#### 3. Triggered Alerts History

**Content:**
```
┌────────────────────────────────────────────────────┐
│  Triggered Alerts (Last 30 Days)                   │
├────────────────────────────────────────────────────┤
│                                                     │
│  Feb 3, 14:23  │ ✓ BTC crossed $50,000            │
│                │   Alert triggered at $50,125      │
│                                                     │
│  Feb 1, 09:15  │ ✓ ETH dropped below $3,000       │
│                │   Alert triggered at $2,985       │
│                                                     │
│  Jan 28, 18:45 │ ✓ SOL changed +12%               │
│                │   Alert triggered at $159         │
│                                                     │
└────────────────────────────────────────────────────┘
```

**Elements:**
- **Timestamp:** When alert was triggered
- **Alert Description:** What condition was met
- **Trigger Value:** Actual price at trigger time

**Actions:**
- Display only (historical record)
- Click row → Show full alert details

---

### Page Actions Summary
1. View all active price alerts
2. See progress toward each alert
3. Create new price alert
4. Edit existing alert
5. Delete alert
6. Enable/disable alert
7. View triggered alerts history
8. Select notification channels per alert

---

## Common UI Components

### Global Components Used Across All Pages

#### 1. Navigation Bar
**Location:** Top of every page, sticky

**Content:**
```
┌────────────────────────────────────────────────────┐
│  Portfolio Tracker    [Dashboard] [Transactions]   │
│                       [Settings]                    │
└────────────────────────────────────────────────────┘
```

**Elements:**
- Logo/brand (clickable → Dashboard)
- Navigation links
- Active state highlighting

---

#### 2. Card Component
**Used:** Throughout app for content grouping

**Structure:**
```
┌────────────────────────────────┐
│  Card Title          [Action]  │
├────────────────────────────────┤
│                                │
│  Card Content                  │
│                                │
└────────────────────────────────┘
```

**Variants:**
- White background
- Rounded corners
- Shadow for elevation
- Optional header with action button

---

#### 3. Button Component

**Primary Button:**
```
┌──────────────────┐
│ + Add Transaction │
└──────────────────┘
Blue background, white text
```

**Secondary Button:**
```
┌────────┐
│ Cancel │
└────────┘
Gray background, dark text
```

**Danger Button:**
```
┌────────┐
│ Delete │
└────────┘
Red background, white text
```

**Text Button:**
```
Edit | View Details
Underline on hover
```

---

#### 4. Form Input Component

**Text Input:**
```
┌──────────────────────────┐
│ Enter value...           │
└──────────────────────────┘
```

**Select Dropdown:**
```
┌──────────────────────────┐
│ Select option...      ▼ │
└──────────────────────────┘
```

**Date Picker:**
```
┌──────────────────────────┐
│ 02/06/2026           📅 │
└──────────────────────────┘
```

**States:**
- Default
- Focus (blue border)
- Error (red border + message)
- Disabled (gray)
- Success (green checkmark)

---

#### 5. Table Component

**Standard Table:**
```
┌────────────────────────────────────────┐
│  Column 1 │ Column 2 │ Column 3 │ ⋮   │
│  ─────────────────────────────────────│
│  Data 1   │ Data 2   │ Data 3   │ ⋮   │
│  Data 1   │ Data 2   │ Data 3   │ ⋮   │
└────────────────────────────────────────┘
```

**Features:**
- Sortable columns (click header)
- Hoverable rows
- Actions menu (⋮)
- Responsive (scrollable on mobile)

---

#### 6. Modal Component

**Structure:**
```
        ┌────────────────────────┐
        │  Modal Title     [✕]  │
        ├────────────────────────┤
        │                        │
        │  Modal Content         │
        │                        │
        ├────────────────────────┤
        │  [Cancel] [Confirm]    │
        └────────────────────────┘
```

**Features:**
- Centered on screen
- Backdrop overlay (semi-transparent)
- Close on backdrop click or X button
- Escape key closes
- Focus trap

---

#### 7. Toast Notification Component

**Success:**
```
┌──────────────────────────────┐
│ ✓ Transaction added successfully │
└──────────────────────────────┘
Green background, appears top-right
```

**Error:**
```
┌──────────────────────────────┐
│ ✗ Failed to save transaction │
└──────────────────────────────┘
Red background, appears top-right
```

**Auto-dismiss:** 5 seconds
**Manual dismiss:** X button

---

#### 8. Badge Component

**Buy Badge:**
```
┌─────┐
│ BUY │
└─────┘
Green background
```

**Sell Badge:**
```
┌──────┐
│ SELL │
└──────┘
Red background
```

**Status Badges:**
- Active (green)
- Inactive (gray)
- Error (red)

---

#### 9. Loading States

**Skeleton Loader:**
```
┌────────────────────────────┐
│ ████████░░░░░░░░░░░░░░░░░ │
│ ████████████░░░░░░░░░░░░░ │
│ ████████░░░░░░░░░░░░░░░░░ │
└────────────────────────────┘
Animated shimmer effect
```

**Spinner:**
```
    ⟳
Rotating spinner
```

**Progress Bar:**
```
████████░░░░░░░░░░ 60%
```

---

#### 10. Empty States

**No Data:**
```
┌────────────────────────────┐
│           📊               │
│   No transactions yet      │
│   [+ Add Your First One]   │
└────────────────────────────┘
```

**No Results:**
```
┌────────────────────────────┐
│           🔍               │
│   No results found         │
│   Try adjusting filters    │
└────────────────────────────┘
```

---

## Responsive Behavior

### Desktop (>1024px)
- Multi-column layouts
- Side-by-side cards
- Full tables visible
- Hover states active

### Tablet (768px - 1024px)
- 2-column layouts
- Stacked cards on smaller screens
- Horizontal scroll for tables
- Touch-friendly targets

### Mobile (<768px)
- Single column layout
- Stacked cards
- Simplified tables (show key columns)
- Bottom sheet modals
- Larger touch targets
- Hamburger menu for navigation

---

## Interaction Patterns

### Data Loading
1. Show skeleton loaders during fetch
2. Fade in content when ready
3. Error state if fetch fails
4. Retry option on error

### Form Submission
1. Disable submit button during processing
2. Show loading spinner on button
3. Success: Toast + redirect
4. Error: Toast + highlight errors

### Real-Time Updates
1. Background price fetching (no blocking)
2. Subtle indicator when data updates
3. Smooth transitions for value changes
4. No page reloads

### Confirmation Dialogs
1. Require confirmation for destructive actions
2. Clear explanation of consequences
3. Two-button choice (Cancel/Confirm)
4. Escape key to cancel

---

## Accessibility Considerations

### Keyboard Navigation
- Tab order follows visual flow
- All interactive elements keyboard accessible
- Visible focus indicators
- Skip to main content link

### Screen Readers
- Semantic HTML elements
- ARIA labels where needed
- Alt text for images
- Form labels properly associated

### Color Contrast
- WCAG AA compliance minimum
- Don't rely on color alone
- Icons + text for status
- High contrast mode support

### Touch Targets
- Minimum 44×44px touch areas
- Adequate spacing between elements
- No hover-only interactions
- Swipe gestures optional

---

## Summary

This design document provides:
- **7 Main Pages:** Complete layouts and interactions
- **40+ Components:** Reusable UI elements
- **100+ Actions:** All user interactions defined
- **Responsive Design:** Works on all screen sizes
- **Accessibility:** Inclusive design patterns

The design prioritizes:
✅ **Clarity:** Data is easy to read and understand
✅ **Efficiency:** Quick access to common tasks
✅ **Consistency:** Reusable patterns throughout
✅ **Feedback:** Clear confirmation of all actions
✅ **Performance:** Fast loading and smooth interactions

Use this document as a reference when building the UI with Livewire and Blade components.

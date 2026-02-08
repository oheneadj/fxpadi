# Requirements Document

## Project Overview

### Purpose
Build a personal portfolio tracking application to monitor cryptocurrency, stocks, and digital precious metals holdings across multiple exchanges, wallets, and brokers from a single unified dashboard.

### Goal
Eliminate the need to manually check multiple platforms daily/weekly by aggregating all investment data with real-time price tracking and intelligent notifications.

---

## User Stories

### Epic 1: Portfolio Visibility

**US-1.1: View Total Portfolio Value**
- **As a** portfolio owner
- **I want to** see my total portfolio value across all assets and locations in one place
- **So that** I don't have to log into multiple exchanges and wallets to know my net worth

**Acceptance Criteria:**
- Total value displayed in USD
- Updates automatically with current prices
- Shows 24-hour change (dollar and percentage)
- Loads in less than 2 seconds

---

**US-1.2: View Holdings by Asset Class**
- **As a** portfolio owner
- **I want to** see my portfolio broken down by asset type (crypto, stocks, metals)
- **So that** I can understand my diversification at a glance

**Acceptance Criteria:**
- Shows total value per asset class
- Shows percentage of total portfolio
- Visual representation (chart or breakdown)
- Updates with price changes

---

**US-1.3: View Holdings by Location**
- **As a** portfolio owner
- **I want to** see which exchanges and wallets hold which assets
- **So that** I know where my money is and can manage my accounts

**Acceptance Criteria:**
- Lists all locations (exchanges, wallets, brokers)
- Shows total value per location
- Shows which assets are in each location
- Includes network information for crypto wallets

---

**US-1.4: View Individual Asset Performance**
- **As a** portfolio owner
- **I want to** see detailed performance for each asset I hold
- **So that** I can identify my best and worst performers

**Acceptance Criteria:**
- Shows current price
- Shows total quantity held
- Shows unrealized P&L (dollar and percentage)
- Shows cost basis (average purchase price)
- Shows 24-hour price change
- Lists all locations where asset is held

---

### Epic 2: Transaction Management

**US-2.1: Record Purchase Transactions**
- **As a** portfolio owner
- **I want to** manually record when I buy an asset
- **So that** the system can track my cost basis and holdings

**Acceptance Criteria:**
- Can search and select asset
- Can select location (wallet/exchange)
- Can enter quantity, price per unit, and total cost
- Can enter optional fees
- Can set transaction date
- Form validates all inputs
- Success confirmation after save
- Holdings automatically updated

---

**US-2.2: Record Sale Transactions**
- **As a** portfolio owner
- **I want to** manually record when I sell an asset
- **So that** the system can calculate my realized gains/losses

**Acceptance Criteria:**
- Same entry process as purchases
- Automatically calculates realized P&L
- Updates remaining holdings
- Cannot sell more than held quantity
- Tracks historical ownership

---

**US-2.3: View Transaction History**
- **As a** portfolio owner
- **I want to** see all my past transactions
- **So that** I can review my trading activity

**Acceptance Criteria:**
- Shows all transactions chronologically
- Can filter by asset, location, type, date range
- Shows transaction details (quantity, price, total, fees)
- Can edit or delete transactions
- Can export transaction history

---

**US-2.4: Easy Asset Search During Entry**
- **As a** portfolio owner
- **I want to** quickly find and select assets when entering transactions
- **So that** I can save time and avoid errors

**Acceptance Criteria:**
- Autocomplete/search functionality
- Searches by symbol or name
- Shows results as I type
- Can handle multi-chain tokens (e.g., USDC on different networks)

---

### Epic 3: Price Tracking

**US-3.1: Automatic Price Updates**
- **As a** portfolio owner
- **I want to** see current prices for all my assets without manual refresh
- **So that** I always know the current value of my portfolio

**Acceptance Criteria:**
- Crypto prices update every 5 minutes
- Stock prices update every 15 minutes during market hours
- Updates happen in background (non-blocking)
- Failed updates don't break the app (fallback to cached prices)
- Last update timestamp visible

---

**US-3.2: Historical Price Charts**
- **As a** portfolio owner
- **I want to** see price history for my assets
- **So that** I can understand price movements and trends

**Acceptance Criteria:**
- Can view charts for different time periods (7d, 30d, 90d, 1y, all time)
- Shows portfolio value over time
- Shows individual asset price history
- Interactive charts

---

### Epic 4: Performance Analytics

**US-4.1: View Profit/Loss Summary**
- **As a** portfolio owner
- **I want to** see how much money I've made or lost
- **So that** I can evaluate my investment performance

**Acceptance Criteria:**
- Shows unrealized P&L (current holdings)
- Shows realized P&L (sold assets)
- Shows overall P&L
- Can filter by time period
- Shows both dollar amounts and percentages

---

**US-4.2: Identify Top Gainers and Losers**
- **As a** portfolio owner
- **I want to** quickly see my best and worst performing assets
- **So that** I can make informed decisions

**Acceptance Criteria:**
- Shows top 5 gainers by percentage
- Shows top 5 losers by percentage
- Shows top gainers/losers by dollar amount
- Updates with current prices
- Only shows currently held assets

---

**US-4.3: Portfolio Health Analysis**
- **As a** portfolio owner
- **I want to** understand if my portfolio is well-diversified
- **So that** I can manage risk appropriately

**Acceptance Criteria:**
- Shows concentration risk (% in top holdings)
- Shows asset allocation breakdown
- Alerts if portfolio is too concentrated
- Provides context and insights

---

### Epic 5: Notifications & Alerts

**US-5.1: Daily Portfolio Summary**
- **As a** portfolio owner
- **I want to** receive a morning summary of my portfolio
- **So that** I can start my day knowing my financial position without logging in

**Acceptance Criteria:**
- Sent daily at 8:00 AM
- Includes total portfolio value
- Includes 24-hour change
- Includes top movers in holdings
- Includes market overview (BTC, ETH, S&P 500)
- Delivered via email and/or Telegram
- Can be disabled if not wanted

---

**US-5.2: Weekly Portfolio Report**
- **As a** portfolio owner
- **I want to** receive a comprehensive weekly report
- **So that** I can review my portfolio health and performance trends

**Acceptance Criteria:**
- Sent every Sunday at 6:00 PM
- Includes weekly performance summary
- Includes portfolio health metrics
- Includes realized P&L for the week
- Includes asset allocation changes
- Delivered via email and/or Telegram

---

**US-5.3: Price Alert Notifications**
- **As a** portfolio owner
- **I want to** be notified when an asset crosses a specific price threshold
- **So that** I can take action on significant price movements

**Acceptance Criteria:**
- Can set alerts per asset
- Can set "above" or "below" thresholds
- Can set percentage change alerts
- Immediate notification when triggered
- Can enable/disable alerts
- Can snooze alerts temporarily
- Delivered via preferred channel (email/Telegram/SMS)

---

**US-5.4: Configure Notification Preferences**
- **As a** portfolio owner
- **I want to** customize which notifications I receive and how
- **So that** I only get relevant information through my preferred channels

**Acceptance Criteria:**
- Can enable/disable daily digest
- Can enable/disable weekly summary
- Can enable/disable price alerts
- Can choose delivery channel per notification type
- Can set quiet hours (no notifications during certain times)
- Changes apply immediately

---

### Epic 6: Market Intelligence

**US-6.1: Market Overview in Notifications**
- **As a** portfolio owner
- **I want to** see what's happening in the broader market
- **So that** I have context for my portfolio performance

**Acceptance Criteria:**
- Includes major crypto prices and 24h change
- Includes stock market indices (S&P 500, NASDAQ)
- Includes crypto market cap and volume
- Included in daily digest
- Highlights unusual market activity

---

**US-6.2: Trending Assets Information**
- **As a** portfolio owner
- **I want to** know what assets are trending
- **So that** I'm aware of market opportunities (informational, not advisory)

**Acceptance Criteria:**
- Shows top trending cryptocurrencies
- Indicates which I don't currently hold
- Shows volume and price changes
- Clearly marked as informational only
- No specific buy/sell recommendations

---

**US-6.3: Asset Correlation Insights**
- **As a** portfolio owner
- **I want to** understand how my assets move together
- **So that** I can assess my actual diversification

**Acceptance Criteria:**
- Shows correlation between holdings
- Identifies highly correlated assets
- Provides simple explanation
- Suggests if portfolio lacks diversification

---

### Epic 7: Multi-Location Tracking

**US-7.1: Manage Wallets and Exchanges**
- **As a** portfolio owner
- **I want to** define all the places where I hold assets
- **So that** I can track assets across multiple platforms

**Acceptance Criteria:**
- Can add new locations (wallets, exchanges, brokers)
- Can specify location type
- Can add network information for wallets
- Can add notes/descriptions
- Can edit and delete locations
- Can see total value per location

---

**US-7.2: Track Multi-Chain Assets**
- **As a** portfolio owner
- **I want to** distinguish between the same token on different networks
- **So that** I accurately track assets like USDC on Ethereum vs BSC

**Acceptance Criteria:**
- Can specify network when adding transactions
- Shows network in asset listings
- Treats same token on different networks as separate
- Prices fetched correctly per network

---

### Epic 8: Data Management

**US-8.1: Export Transaction History**
- **As a** portfolio owner
- **I want to** export my transaction data
- **So that** I can use it for tax purposes or external analysis

**Acceptance Criteria:**
- Can export as CSV
- Can export as Excel
- Includes all transaction details
- Can filter export by date range
- Can filter by asset or location

---

**US-8.2: Portfolio Snapshot Export**
- **As a** portfolio owner
- **I want to** generate a PDF report of my current portfolio
- **So that** I can share or archive my portfolio status

**Acceptance Criteria:**
- Professional PDF format
- Includes all key metrics
- Includes charts and visualizations
- Includes timestamp
- Can be generated on-demand

---

### Epic 9: System Reliability

**US-9.1: Graceful API Failure Handling**
- **As a** portfolio owner
- **I want to** still see my portfolio even if price APIs are down
- **So that** temporary API issues don't prevent me from accessing my data

**Acceptance Criteria:**
- Shows last known prices if API unavailable
- Displays timestamp of last successful update
- Automatically retries failed API calls
- Logs errors for review
- No data loss

---

**US-9.2: Data Integrity Protection**
- **As a** portfolio owner
- **I want to** be confident my transaction data is safe and accurate
- **So that** I can trust the system with my financial records

**Acceptance Criteria:**
- Transactions are immutable (cannot be accidentally modified)
- All changes are logged
- Database backed up daily
- Can recover from system failures
- Audit trail available

---

### Epic 10: Performance & Usability

**US-10.1: Fast Dashboard Loading**
- **As a** portfolio owner
- **I want to** see my portfolio immediately when I open the app
- **So that** I don't waste time waiting for data to load

**Acceptance Criteria:**
- Dashboard loads in under 2 seconds
- Price updates happen in background
- No page freezing during updates
- Smooth, responsive interface

---

**US-10.2: Simple Transaction Entry**
- **As a** portfolio owner
- **I want to** add a transaction in minimal steps
- **So that** I can quickly log my trades

**Acceptance Criteria:**
- Can complete transaction entry in under 30 seconds
- Smart defaults (current date, current price option)
- Clear validation messages
- Confirmation on save
- Can immediately add another transaction

---

**US-10.3: Mobile-Friendly Interface**
- **As a** portfolio owner
- **I want to** check my portfolio on my phone
- **So that** I can monitor my investments on the go

**Acceptance Criteria:**
- Responsive design works on mobile
- Touch-friendly controls
- Readable text on small screens
- Key metrics visible without scrolling

---

## User Profile

**Primary User:** Individual investor managing personal portfolio  
**Transaction Frequency:** Weekly to monthly (occasional daily)  
**Technical Proficiency:** Developer-level (building for personal use)  
**Investment Types:** Crypto, stocks, digital precious metals  
**Number of Locations:** 10+ (multiple exchanges and wallets)

---

## Functional Requirements

### 1. Asset Management

#### 1.1 Supported Asset Types
- **Cryptocurrency** (Bitcoin, Ethereum, Solana, BNB, altcoins, etc.)
- **Stocks** (US equities: AAPL, NVDA, TSLA, etc.)
- **Digital Precious Metals** (PAXG, tokenized gold/silver)

#### 1.2 Asset Attributes
Each asset must store:
- Symbol (e.g., BTC, AAPL, PAXG)
- Full name (e.g., Bitcoin, Apple Inc.)
- Asset type (crypto/stock/metal)
- Network (for crypto: Ethereum, BSC, Solana, etc.)
- Contract address (for tokens)
- API identifier (CoinGecko ID, stock ticker)
- Logo URL

#### 1.3 Asset Search
- Search assets by symbol or name
- Autocomplete suggestions during transaction entry
- Support for multi-chain assets (e.g., USDC on ETH and BSC)

### 2. Location Tracking

#### 2.1 Location Types
- **Exchanges:** Binance, Coinbase, Kraken, Bybit, etc.
- **Wallets:** MetaMask, Trust Wallet, Phantom, SafePal, hardware wallets
- **Brokers:** Robinhood, E*TRADE, Fidelity, etc.

#### 2.2 Location Attributes
- Name (e.g., "MetaMask - Main")
- Type (wallet/exchange/broker)
- Network (for wallets: ETH, BSC, Solana, etc.)
- Wallet address (optional, for reference)
- Notes field (custom information)

#### 2.3 Multi-Location Support
- Track same asset across multiple locations
- View holdings grouped by location
- View holdings grouped by asset across all locations

### 3. Transaction Management

#### 3.1 Transaction Types
- **Buy:** Record purchase with cost basis
- **Sell:** Record sale with realized P&L

#### 3.2 Transaction Entry (Manual)
User must be able to manually enter:
- Asset (via search/autocomplete)
- Location (wallet/exchange)
- Transaction type (buy/sell)
- Quantity
- Price per unit
- Total cost (auto-calculated or manual)
- Fee (optional)
- Transaction date and time
- Notes (optional)

#### 3.3 Transaction History
- View all transactions chronologically
- Filter by asset, location, type, date range
- Edit/delete transactions
- Export transaction history

#### 3.4 Sell Transaction Logic
When selling:
- Record sale price and quantity
- Calculate realized P&L against cost basis
- Update remaining holdings
- Track historical ownership (user held X asset from Date A to Date B)

### 4. Portfolio Dashboard

#### 4.1 Total Portfolio View (PRIMARY VIEW)
Display:
- **Total portfolio value** (in USD)
- **Today's change** (dollar amount and percentage)
- **24h change** (dollar amount and percentage)

#### 4.2 Asset Class Breakdown
Group holdings by:
- Cryptocurrency (total value, percentage of portfolio)
- Stocks (total value, percentage of portfolio)
- Precious Metals (total value, percentage of portfolio)

Display as pie chart or bar chart.

#### 4.3 Location Breakdown
Group holdings by exchange/wallet:
- Binance: $X,XXX (X%)
- MetaMask: $X,XXX (X%)
- Trust Wallet: $X,XXX (X%)
- etc.

Display as list or chart.

#### 4.4 Individual Asset Performance
For each asset held, show:
- Current price
- Total quantity held
- Total value
- Cost basis (average buy price)
- Unrealized P&L (dollar and percentage)
- 24h price change
- Locations where held (with quantities)

#### 4.5 Top Gainers/Losers
Display top 5 performing assets:
- By percentage gain/loss
- By dollar gain/loss
- For current holdings only

#### 4.6 Realized P&L Summary
- Total realized gains (all time)
- Total realized losses (all time)
- Net realized P&L
- Filter by time period (month, quarter, year, all time)

### 5. Price Tracking

#### 5.1 Real-Time Price Updates
- Fetch cryptocurrency prices every 5 minutes
- Fetch stock prices every 15 minutes (during market hours)
- Fetch stock prices once daily (outside market hours)
- Update portfolio values automatically

#### 5.2 Historical Price Data
- Store daily price snapshots for all held assets
- Enable historical chart viewing (7d, 30d, 90d, 1y, all time)
- Calculate historical portfolio value

#### 5.3 Price Sources
- **Crypto:** CoinGecko API (primary), CoinMarketCap (fallback)
- **Stocks:** Alpha Vantage API or Yahoo Finance
- **Metals:** Metals-API or similar

#### 5.4 Price Display
- Show current price on dashboard
- Show 24h change (dollar and percentage)
- Show high/low for the day
- Support multiple fiat currencies (USD primary)

### 6. Notifications

#### 6.1 Daily Digest
**Trigger:** Every morning at 8:00 AM  
**Content:**
- Total portfolio value
- 24h change (dollar and percentage)
- Market overview (BTC, ETH, S&P 500 movements)
- Top 3 gainers in holdings
- Top 3 losers in holdings
- Trending market news (optional)

#### 6.2 Weekly Summary
**Trigger:** Every Sunday at 6:00 PM  
**Content:**
- Weekly performance summary
- Portfolio health check (concentration risk, diversification)
- Asset allocation changes
- Realized P&L for the week
- Top performers of the week

#### 6.3 Real-Time Price Alerts
**Triggers:**
- Asset crosses user-defined price threshold (above/below)
- Asset moves X% in 24h (user-defined)
- Significant volume changes in held assets

**Customization:**
- User sets thresholds per asset
- User can enable/disable specific alerts
- Snooze alerts for X hours

#### 6.4 Notification Channels
- **Email** (always available)
- **Telegram** (preferred for real-time)
- **SMS** (optional, via Twilio)

#### 6.5 Notification Preferences
User can configure:
- Which channels to use for each notification type
- Frequency (disable daily/weekly/real-time)
- Quiet hours (no notifications during certain times)

### 7. Market Intelligence

#### 7.1 Market Overview
Include in daily digest:
- Major crypto prices (BTC, ETH) and 24h change
- Stock market indices (S&P 500, NASDAQ) and change
- Crypto market cap and 24h volume
- Top trending cryptocurrencies (not held by user)

#### 7.2 Portfolio Health Metrics
Weekly analysis:
- **Concentration risk:** Percentage of portfolio in top 3 holdings
- **Diversification score:** Number of uncorrelated assets
- **Asset allocation drift:** Changes from target allocation
- **Correlation analysis:** How assets move together

#### 7.3 Holdings Analysis
- Compare asset performance against portfolio average
- Identify underperforming assets
- Track holding periods (short-term vs long-term)
- Calculate average holding period per asset type

### 8. Reporting & Analytics

#### 8.1 Performance Charts
- Portfolio value over time (line chart)
- Asset allocation over time (stacked area chart)
- P&L by asset (bar chart)
- Location distribution (pie chart)

#### 8.2 Time Period Filters
All views should support:
- Today
- 7 days
- 30 days
- 90 days
- Year to date
- 1 year
- All time
- Custom date range

#### 8.3 Export Functionality
- Export transaction history (CSV, Excel)
- Export portfolio snapshot (PDF report)
- Export tax report (realized gains/losses)

---

## Non-Functional Requirements

### 1. Performance

#### 1.1 Response Times
- Dashboard load: < 2 seconds
- Transaction entry: < 1 second
- Price updates: Background (non-blocking)
- Search autocomplete: < 300ms

#### 1.2 Scalability
- Support 100+ assets
- Support 1,000+ transactions
- Support 50+ locations
- Handle 5 years of historical data

### 2. Reliability

#### 2.1 Uptime
- Target: 99% uptime for personal use
- Graceful degradation if price API unavailable
- Queue system for background jobs

#### 2.2 Data Integrity
- Transaction data must be immutable (audit log)
- Price snapshots must be timestamped
- Database backups daily
- No data loss on system failure

#### 2.3 Error Handling
- Retry failed API calls (exponential backoff)
- Log all errors
- Notify user of critical failures (via email)
- Fallback to cached prices if API unavailable

### 3. Security

#### 3.1 Data Protection
- Secure storage of API keys (environment variables)
- No storage of exchange credentials
- HTTPS only in production
- Regular security updates

#### 3.2 Access Control
- Single user system (no multi-tenancy)
- Optional password protection
- Session timeout after inactivity

### 4. Usability

#### 4.1 User Interface
- Clean, minimal design
- Responsive (desktop and mobile)
- Dark mode support (optional)
- Fast navigation between views

#### 4.2 Data Entry
- Minimal clicks to add transaction
- Smart defaults (current date, current price)
- Form validation with clear error messages
- Undo capability for recent transactions

#### 4.3 Feedback
- Loading indicators for async operations
- Success/error notifications (toast messages)
- Real-time updates (Livewire reactivity)

### 5. Maintainability

#### 5.1 Code Quality
- Follow Laravel best practices
- PSR-12 coding standards
- Comprehensive comments
- Component-based architecture

#### 5.2 Testing
- Unit tests for calculations
- Feature tests for critical flows
- Manual testing checklist

#### 5.3 Documentation
- Code documentation (PHPDoc)
- README with setup instructions
- Architecture documentation
- API integration guides

---

## Technical Constraints

### 1. Technology Stack
- **Backend:** Laravel 11
- **Frontend:** Livewire 3, Alpine.js 3
- **Database:** MySQL 8.0+ or PostgreSQL 13+
- **Queue:** Redis
- **Cache:** Redis
- **Server:** User's existing hosting

### 2. API Rate Limits
- **CoinGecko:** 10-30 calls/minute (free tier)
- **Alpha Vantage:** 5 calls/minute, 500/day (free tier)
- **Telegram:** 30 messages/second

**Mitigation:**
- Batch API requests
- Aggressive caching (5-15 min for prices)
- Rate limiting on application side

### 3. Hosting Environment
- User has existing domain and hosting
- Must work on shared hosting or VPS
- No specific server requirements beyond Laravel 11

### 4. Budget
- Free tier APIs preferred
- Minimal ongoing costs
- Optional: SMS notifications (pay as you go)

---

## Future Enhancements (Out of Scope for MVP)

### Phase 2 Features
- API integration (auto-import transactions)
- Tax reporting (capital gains calculations)
- Physical asset tracking (guitars, cars, etc.)
- AI-powered investment insights
- Natural language transaction entry
- Conversational portfolio queries
- Multi-user support

### Phase 3 Features
- Mobile app (native or PWA)
- Webhook support for price alerts
- Integration with tax software
- Portfolio rebalancing recommendations
- DeFi protocol tracking (staking, LP positions)

---

## Success Criteria

### MVP Success Metrics
1. ✅ All transactions manually entered in < 30 seconds
2. ✅ Portfolio value updated automatically every 5-15 minutes
3. ✅ Daily digest received every morning
4. ✅ Accurate P&L calculations (tested against manual calculations)
5. ✅ Dashboard loads in < 2 seconds with 50+ assets

### User Satisfaction
- Reduces time spent checking exchanges from 30 min/day to < 5 min/day
- Eliminates need to use spreadsheets
- Provides actionable insights via notifications
- Clear visibility into overall portfolio performance

---

## Assumptions

1. User will manually enter all transactions (no API auto-import)
2. User has reliable internet connection
3. Price APIs remain free and accessible
4. User manages single portfolio (not multiple portfolios)
5. All transactions are in USD (or converted to USD)
6. User is comfortable with command-line setup (Laravel developer)

---

## Dependencies

### External Services
- CoinMarketCap API (cryptocurrency prices)
- Binance API (cryptocurrency prices)
- Alpha Vantage API or Yahoo Finance (stock prices)
- Telegram Bot API (notifications)
- SMTP server (email notifications)
- Optional: Twilio (SMS notifications)

### Internal Dependencies
- User's hosting environment
- Domain with SSL certificate
- Redis server (for queues and cache)
- MySQL or PostgreSQL database

---

## Risks & Mitigation

### Risk 1: API Rate Limiting
**Impact:** High - Core functionality affected  
**Probability:** Medium  
**Mitigation:**
- Use free tier wisely (batch requests)
- Implement caching (5-15 min)
- Have fallback APIs ready
- Monitor usage against limits

### Risk 2: Price API Downtime
**Impact:** Medium - Stale prices temporarily  
**Probability:** Low  
**Mitigation:**
- Cache last known prices
- Display timestamp of last update
- Automatic retry with exponential backoff
- Fallback to alternative APIs

### Risk 3: Data Loss
**Impact:** Critical - Loss of transaction history  
**Probability:** Very Low  
**Mitigation:**
- Daily database backups
- Transaction log (immutable)
- Version control for code
- Regular exports of data

### Risk 4: Calculation Errors
**Impact:** High - Incorrect P&L reporting  
**Probability:** Low  
**Mitigation:**
- Comprehensive unit tests
- Manual verification against known values
- Peer review of calculation logic
- Logging for audit trail

---

## Acceptance Criteria

### Feature Complete When:
1. ✅ User can add buy/sell transactions for all asset types
2. ✅ Dashboard shows accurate real-time portfolio value
3. ✅ Daily digest sent every morning via email and Telegram
4. ✅ Weekly summary sent every Sunday
5. ✅ Price alerts trigger correctly
6. ✅ P&L calculations match manual calculations
7. ✅ All historical data retained and accessible
8. ✅ Application performs within defined response times
9. ✅ No critical bugs in core functionality
10. ✅ Documentation complete and accurate

---

## Revision History

| Version | Date | Changes | Author |
|---------|------|---------|--------|
| 1.0 | 2026-02-06 | Initial requirements document | - |

# MaxConnect Ad Data Aggregator

A small Laravel + Vue + Inertia + Tailwind app that fetches digital marketing campaign data from an external API, aggregates metrics, and displays the totals.

## What it does

- Fetches campaign data from the MaxConnect API (10 campaigns with 6 metrics each)
- Aggregates and sums: **budget**, **impressions**, **clicks**, **conversions**, **users**, **sessions**
- Displays totals on a clean, responsive dashboard
- Handles flaky APIs: retries on 5xx errors (3 attempts), surfaces 4xx errors gracefully
- No database required—data is fetched on each page load

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ and npm

## Setup

1. **Clone and install dependencies**

   ```bash
   cd max-connect
   composer install
   npm install
   ```

2. **Configure environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Add your API token to `.env`. Optional:
   - `MAXCONNECT_API_URL` – API base URL (default: test API)
   - `MAXCONNECT_API_TOKEN` – Bearer token (required)
   - `MAXCONNECT_API_RETRY_ATTEMPTS` – Retry count (default: 3)
   - `MAXCONNECT_API_RETRY_DELAY_MS` – Delay between retries in ms (default: 1000)

3. **Build assets**

   ```bash
   npm run dev
   ```

   (Or `npm run build` for production.)

4. **Run the app**

   Use **two terminals**:
   - Terminal 1: `npm run dev` (Vite dev server on port 5173 — don’t open this URL in the browser)
   - Terminal 2: `php artisan serve` (Laravel on port 8000)

   Open [http://localhost:8000](http://localhost:8000) in your browser. The app will load assets from the Vite dev server automatically.

## Project structure

- `app/Services/MaxConnectApiService.php` – API client with auth, retries, and error handling
- `app/Services/MaxConnectApiException.php` – Custom exception for API failures
- `app/Services/CampaignMetricsAggregator.php` – Aggregates and formats metrics
- `app/Http/Controllers/AdDataController.php` – Fetches data, aggregates, renders Inertia page
- `resources/js/Pages/AdData/Index.vue` – Vue dashboard component
- `config/maxconnect.php` – API configuration

## Error handling

- **5xx / network errors**: Retries up to 3 times with configurable delay, then shows an error state with a retry link.
- **4xx**: No retries; shows a clear error message (e.g. auth failure).
- **Invalid response**: Throws a descriptive exception and shows the error state.

## Additional

- Retry logic for transient API failures
- Config-driven API URL, token, and retry settings
- Clear error states with retry actions
- Number formatting for large totals
- Dark-themed UI with emerald accents
- Responsive grid layout

## License

MIT

# Student Profile Dashboard

A Laravel dashboard that displays student profile data from a FlutterFlow app via Supabase.

## Architecture

```
FlutterFlow App → writes data → Supabase (PostgreSQL)
                                      ↓
                        Laravel Dashboard (reads data)
                                      ↓
                              ngrok (public URL)
```

## Requirements

- PHP 8.3+ with extensions: `pdo_sqlite`, `sqlite3`, `pdo_pgsql`, `pgsql`, `openssl`, `curl`
- Composer
- Node.js & npm
- ngrok (for public access)

## Setup

### 1. Clone and install

```bash
git clone https://github.com/bjbaritugo14/bart.git
cd bart
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate
```

### 2. Configure Supabase

Edit `.env` and fill in your Supabase credentials:

```env
SUPABASE_URL=https://bjwkqilpbmjhhppdauoz.supabase.co
SUPABASE_KEY=your-api-key-from-supabase-settings-api-keys
SUPABASE_DB_HOST=aws-1-ap-northeast-1.pooler.supabase.com
SUPABASE_DB_PORT=5432
SUPABASE_DB_DATABASE=postgres
SUPABASE_DB_USERNAME=postgres.bjwkqilpbmjhhppdauoz
SUPABASE_DB_PASSWORD=your-database-password
```

**Where to find these values:**
- **API Key**: Supabase Dashboard → Settings → API Keys → `anon` or `service_role`
- **DB Host/Port/User**: Supabase Dashboard → Connect button → Direct tab → Session pooler
- **DB Password**: The password you set when creating the Supabase project

### 3. Enable PHP extensions

Open `php.ini` (find it with `php --ini`) and uncomment:

```ini
extension=pdo_sqlite
extension=sqlite3
extension=pdo_pgsql
extension=pgsql
extension=openssl
extension=curl
```

### 4. Run the app

```bash
php artisan serve
```

Open http://127.0.0.1:8000/dashboard

### 5. Expose with ngrok (optional)

ngrok makes your local dashboard accessible from the internet.

**Install ngrok:**
- Download from https://ngrok.com/download
- Or install via: `choco install ngrok` (Windows) / `brew install ngrok` (Mac)

**Authenticate (one-time):**
```bash
ngrok config add-authtoken YOUR_AUTH_TOKEN
```
Get your token from https://dashboard.ngrok.com/get-started/your-authtoken

**Run ngrok:**
```bash
ngrok http 8000
```

This gives you a public URL like `https://xxxx.ngrok-free.app` that forwards to your local Laravel app.

**Use in FlutterFlow:**
You can point FlutterFlow API calls/webhooks to:
```
POST https://your-ngrok-url.ngrok-free.app/api/webhook/flutterflow
```

## Features

- Student profile cards with photo, name, course, year
- Search by name or course
- Individual profile detail pages
- Stats overview (total students, courses, year levels)
- Webhook endpoint for FlutterFlow
- Real-time data from Supabase

## Notes

- Photo URLs from Facebook CDN expire. Use Supabase Storage for permanent image hosting.
- The `.env` file is gitignored — you need to configure it on each machine.
- The Session Pooler connection is used because Supabase direct connections are IPv6-only.

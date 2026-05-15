# Cuci Mobil Motor — AGENTS.md

## Stack

- **Laravel 12** (PHP 8.2+, MySQL via XAMPP)
- **Tailwind CSS v4** via Vite (`@tailwindcss/vite` plugin)
- **Alpine.js 3.x** (CDN, only on `orders.create` view)
- **Auth**: Login/register built-in (no Breeze/Jetstream). 2 roles: `admin` & `user`
- No API

## Setup & commands

| Command | What it does |
|---|---|
| `composer setup` | Full install: deps, `.env`, key, migrate, npm, build |
| `composer dev` | Runs 4 parallel processes: `serve`, `queue:listen`, `pail` (logs), `vite` |
| `composer test` | Clears config, runs `php artisan test` |
| `npm run build` | Builds frontend assets via Vite |

Testing uses in-memory SQLite (`:memory:`).

## App structure

- **3 tables**: `services`, `customers`, `orders` — all migrated, already applied
- **Models**: `Service`, `Customer`, `Order` in `app/Models/` with standard Eloquent relationships
- **Controllers**: `AuthController`, `ServiceController`, `OrderController`, `ReportController` in `app/Http/Controllers/`
- **Export**: `ReportExport` in `app/Exports/` — generates XLSX via PhpSpreadsheet (`phpoffice/phpspreadsheet`)
- **Middleware**: `AdminMiddleware` in `app/Http/Middleware/`, registered as `admin` alias in `bootstrap/app.php`
- **Routes**: All in `routes/web.php` — guest routes (login/register), auth routes (orders, reports, reports/export, orders.receipt), admin routes (services)
- **Views**: Blade under `resources/views/` — layout in `layouts/app.blade.php`, dashboard at `dashboard.blade.php`, plus `services/`, `orders/`, `reports/` subdirectories
- **Receipt**: `orders.receipt` route (`GET /orders/{order}/struk`) — standalone print-friendly page, auto-prints via `window.print()`, Courier New monospace font, 80mm width, no nav/sidebar

## Key conventions

- **Queue numbering**: Resets daily — `Order::whereDate('created_at', today())->max('queue_number') + 1`
- **Status values**: `menunggu` → `proses` → `selesai` (only `menunggu` orders can be deleted)
- **Price**: Auto-calculated from `service.price` on order create/update, stored in `total_price`
- **Vehicle types**: `mobil` or `motor` (lowercase, used in both `services.type` and `customers.vehicle_type`)
- **Price display**: `number_format($x, 0, ',', '.')` in views
- **Session**: Uses `database` driver (table exists from default migration)
- **Env**: `.env` has `DB_CONNECTION=mysql`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`

## Auth & roles

- **Admin** can: manage services, orders, reports
- **User** can: create/view orders, reports (cannot manage services)
- `User::isAdmin()` checks `$this->role === 'admin'`
- `admin` middleware alias in `bootstrap/app.php` — applied to `services` routes

## Seeder

Creates 2 users + 5 services + 12 customers + 20 orders spread across 3 hari.

| Email | Password | Role |
|---|---|---|
| `admin@admin.com` | `admin123` | admin |
| `user@user.com` | `user123` | user |

Services: 3 mobil (50k/80k/150k) and 2 motor (20k/35k). Already seeded.

# Inventory Management System

[![Tests](https://github.com/abdullah-sdev/InventoryManagementSystem/actions/workflows/tests.yml/badge.svg)](https://github.com/abdullah-sdev/InventoryManagementSystem/actions/workflows/tests.yml)
[![License](https://img.shields.io/badge/license-MIT-blue)](LICENSE)

A complete inventory management web application — products, suppliers, stock tracking, purchase and sales orders, and reporting. Built with **Laravel 13**, tested with **Pest**, styled with **Tailwind CSS**.

![Dashboard](docs/screenshots/dashboard.png)

## Features

- **Catalog management** — categories, suppliers, and products with full CRUD (admin only)
- **Stock tracking** — one stock row per product (unique constraint), with an immutable **stock movement audit trail** (who, when, quantity delta, reason)
- **Purchase orders** — draft → *receive*: receiving increments stock atomically and records each movement
- **Sales orders** — draft → *fulfill*: fulfilment deducts stock and refuses to oversell (negative stock is impossible)
- **Dashboard** — live KPIs (inventory value, low stock, pending orders), low-stock alerts, recent activity
- **Reports** — status and low-stock reporting
- **Queued low-stock alerts** — stock changes dispatch a queued job that emails admins when products fall to/below their minimum quantity
- **Search & filters** — every list supports search, pagination, and status/low-stock/date filters
- **Authentication & authorization** — Breeze auth with enforced email verification; role-based access via `spatie/laravel-permission` (`admin` vs regular user)

## Screenshots

| Login | Products |
|---|---|
| ![Login](docs/screenshots/login.png) | ![Products](docs/screenshots/products.png) |

| Purchase order (receive flow) |
|---|
| ![Purchase order](docs/screenshots/purchase-order.png) |

## Tech stack

| Layer | Choice |
|---|---|
| Framework | Laravel 13 (PHP 8.6) |
| Frontend | Blade + Tailwind CSS 3 + Alpine.js, bundled with Vite 7 |
| Database | SQLite (works on MySQL/PostgreSQL via config) |
| Auth | Laravel Breeze + email verification |
| Permissions | spatie/laravel-permission |
| Tests | Pest 5 (feature tests, SQLite `:memory:`) |
| Style | Laravel Pint (enforced in CI) |
| CI | GitHub Actions — Pint + full test suite on every push/PR |

## Requirements

- PHP 8.6 with `pdo_sqlite`
- [Composer](https://getcomposer.org)
- Node.js 18+ and npm
- Git

## Installation

```bash
git clone <your-repository-url>
cd InventoryManagementSystem

composer install
cp .env.example .env
php artisan key:generate

# Create the SQLite database file (it is gitignored):
touch database/database.sqlite
# PowerShell: New-Item database/database.sqlite

php artisan migrate --seed   # 17 migrations + roles + demo users + demo data

npm install
npm run build
```

## Running

```bash
php artisan serve        # → http://localhost:8000
```

Or run everything (server + queue worker + logs + Vite hot reload) with:

```bash
composer dev
```

## Demo accounts

Created by the seeders, all pre-verified — log in immediately:

| Email | Role |
|---|---|
| `manager@example.com` | admin (full `/admin` access) |
| `test@example.com` | admin |
| `staff@example.com` | regular user (no admin routes) |

Password for all accounts: `password`

> Demo data is realistic (25 products, 10 purchase orders, 12 sales orders) and safe to reset at any time with `php artisan migrate:fresh --seed`.

## Testing

```bash
composer test          # 77 tests, 251 assertions (~9s, in-memory SQLite — no setup)
./vendor/bin/pint      # code style (Laravel Pint)
```

GitHub Actions runs both on every push and pull request.

## How it works — engineering decisions

- **Concurrency-safe stock updates** — purchase-order receive, sales-order fulfil, and manual stock edits run inside `DB::transaction` with `lockForUpdate()`, so simultaneous requests can't corrupt quantities
- **Overselling is impossible** — fulfilment validates sufficient stock under the lock and aborts with a validation error otherwise
- **Stored order totals** — `purchase_orders.total` / `sales_orders.total` are written at save time (backfilled by migration), not recomputed on every read
- **Deletion safety** — controllers refuse destructive deletes and database foreign keys use `restrict`: no cascades, no soft deletes, no accidental data loss
- **Audit trail** — every quantity change writes a `stock_movements` row with user and reason; movement history can never be deleted through the UI
- **Queued notifications** — low-stock checks run as a queued job (`database` queue) so HTTP requests stay fast

Full decision log: see `PROJECT_STATUS.md`.

## Project status

- 77 passing tests / 251 assertions, Pint clean, CI configured
- 44 admin routes, 17 migrations, 10 models
- Remaining work and roadmap: [`PROJECT_STATUS.md`](PROJECT_STATUS.md)

## License

MIT — see [LICENSE](LICENSE).

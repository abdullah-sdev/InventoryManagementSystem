# Inventory Management System — Project Status

Last updated: 2026-12-04
Repo: `C:\laragon\www\InventoryManagementSystem`
Branch: `main` (single branch, no remotes, no tags, no stashes)
Working tree: **uncommitted** (no commit was made)

## Stack

- Laravel 13.45.0 (PHP 8.6.0)
- Laravel Breeze (Blade + Tailwind) for auth
- `spatie/laravel-permission` for roles
- SQLite for local development (`database/database.sqlite`)
- Vite 7 + Tailwind for frontend assets
- Pest 5 for tests

## Verification (run 2026-12-04)

| Check | Result |
|---|---|
| `php artisan test` | 74 passed / 246 assertions |
| `php artisan route:list --path=admin` | 44 admin routes |
| `php artisan migrate:status` | 17 migrations, all `Ran` |
| `php artisan view:cache` | Blade cached successfully |
| `vendor/bin/pint --test app database routes tests` | passed |
| `php artisan db:seed` (run twice) | idempotent; demo data skipped on second run |
| `php artisan migrate:fresh --seed` | 6 categories, 6 suppliers, 25 products, 10 POs, 12 SOs |
| Seed consistency check | no negative stock, 4 low-stock items, totals match line items |
| `npm run build` | succeeded |

## Demo data

`DatabaseSeeder` seeds roles, users, and `DemoDataSeeder`. Running `php artisan migrate:fresh --seed` wipes the database and loads a production-like dataset:

| Table | Rows |
|---|---|
| users | 3 |
| categories | 6 |
| suppliers | 6 |
| products | 25 |
| stocks | 25 (4 low-stock) |
| stock_movements | 55 |
| purchase_orders / items | 10 / 19 (7 received, 3 pending) |
| sales_orders / items | 12 / 24 (8 delivered, 4 pending) |

Demo logins (all verified, password `password`):

- `test@example.com` — admin
- `manager@example.com` — admin
- `staff@example.com` — user

`DemoDataSeeder` skips if products already exist, so `php artisan db:seed` can be re-run safely. Use `php artisan migrate:fresh --seed` to reset to the demo dataset.

## What is done

### Access control

- Breeze login/register, profile editing, and email verification (`User` implements `MustVerifyEmail`).
- `/dashboard` and `/admin/*` require `auth` + `verified`; admin routes also require `role:admin`.
- Guests are redirected to login before the role check (middleware order fixed).
- `RoleSeeder` and `UserFactory` use `findOrCreate`; `DatabaseSeeder` is idempotent.

### Dashboard

- Inventory value, product count, low-stock count, pending purchase orders, pending sales orders.
- Low-stock alerts, recent stock movements (with the acting user), recent purchase and sales orders.

### Master data

- Categories: index (search, pagination, product counts), create, edit, update, delete. Delete blocked while products reference the category. Name validated and unique.
- Suppliers: index (search, pagination, product counts), create, show (products + purchase orders), edit, update, delete. Delete blocked while products or purchase orders reference the supplier.
- Products: index (search by name/SKU, pagination), create (creates the stock row with a configurable minimum), show (stock + movement history with user), edit, update, delete. Delete blocked while purchase/sales items reference the product; otherwise stock rows and movements are removed in a transaction. SKU validated and unique.

### Stock

- Full CRUD on `stocks` with `{stock}` model binding.
- Index search (name/SKU) plus a "low stock only" filter and pagination.
- Low-stock highlighting on index, show, product show, dashboard, and reports.
- Movement history with date, type, quantity, acting user, and reason.
- Creating stock with quantity > 0 writes an `in` movement; editing quantity writes an `in`/`out` movement for the delta.
- Deleting a stock row is blocked when it has quantity or movement history.
- `stocks.product_id` has a database unique index.

### Purchase orders

- Index with supplier search, status filter, pagination, and stored total.
- Create with dynamic line items, show, edit, update, delete while pending.
- Receiving locks the order, updates `stocks.quantity`, writes an `in` movement with the acting user and reason, and marks the order `received`.
- Receiving twice does not double stock.
- Received orders cannot be edited or deleted.
- Nested item validation: product exists, quantity ≥ 1, unit price ≥ 0.

### Sales orders

- Index with customer search, status filter, pagination, and stored total.
- Create, show, edit, update, delete while pending.
- Fulfilment locks the order and stock rows, checks aggregate quantity per product, decrements stock, writes `out` movements with the acting user and reason, and marks the order `delivered`.
- Insufficient stock raises a validation error and rolls the transaction back.
- Delivered orders cannot be edited, deleted, or fulfilled again.
- Nested item validation: product exists, quantity ≥ 1, price ≥ 0.

### Reports

- `/admin/reports`: inventory value, low-stock alerts, paginated inventory table, and purchase/sales order logs.
- Optional `from`/`to` date range filters the order logs.

### Cross-cutting

- Global success/error/info flash messages and an error bag in the app layout.
- Navigation (desktop + responsive) links to Sales Orders and Reports.
- Deletion safety in controllers plus restrictive database foreign keys; order create/update/delete run in transactions.
- Order totals are stored on `purchase_orders.total` and `sales_orders.total` (backfilled from line items).
- Stock-changing actions use row locks (`lockForUpdate`) to avoid double-apply/oversell.

## What is left

1. **All work is uncommitted** on `main`. Commit when the team is ready.
2. **No click-to-sort column headers.** Lists have fixed sensible ordering (name, newest, product) but users cannot re-sort.
3. **No soft deletes.** Deleting a product removes its stock history; database foreign keys restrict deletes of referenced rows.
4. **Public `/` is still the stock Laravel welcome page** (the app itself lives behind `/dashboard` and `/admin`).
5. **Email verification uses the local `log` mail driver.** Verification links land in `storage/logs/laravel.log`; configure a real mailer for production.
6. **Out of scope:** CSV/PDF export, barcode/SKU scanning, multi-warehouse stock, customer records, invoice printing, notifications.

## Tests

`php artisan test` — 74 tests / 246 assertions.

- `tests/Feature/Admin/AccessTest.php` — guest redirect, non-admin 403, admin 200.
- `tests/Feature/Admin/CategorySupplierTest.php` — CRUD, validation, delete guards.
- `tests/Feature/Admin/ProductStockTest.php` — product create/stock row, update, delete safety, stock CRUD and movements.
- `tests/Feature/Admin/PurchaseOrderTest.php` — create, nested validation, receive, double-receive, show, update, delete, received-order guards.
- `tests/Feature/Admin/SalesOrderTest.php` — create, fulfil, insufficient stock, show/update, delete, delivered-order guards.
- `tests/Feature/Admin/ReportTest.php` — inventory value and low-stock alerts.
- `tests/Feature/Admin/RemainingWorkTest.php` — dashboard stats, verification gate, search/filter/pagination, minimum stock, stored totals, stock delete guard, movement user, report date range, unique stock row.
- `tests/Feature/Admin/SmokeTest.php` — renders all 24 admin screens.
- `tests/Feature/DemoDataSeederTest.php` — demo dataset counts, low-stock count, totals, idempotency.

## Verification commands

```bash
php artisan test
php artisan route:list --path=admin
php artisan migrate:status
php artisan view:cache
vendor/bin/pint --test app database routes tests
npm run build
php artisan serve
```

## Notes

- Deletion rules: categories with products, suppliers with products or POs, products used in any order, and received/delivered orders cannot be deleted.
- Purchase/sales order totals are persisted and recalculated on create/update.
- Stock movements record `user_id` (nullable for rows created before the audit column existed).

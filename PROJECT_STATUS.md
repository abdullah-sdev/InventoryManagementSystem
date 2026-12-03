# Inventory Management System — Project Status

Last updated: 2026-12-03
Repo: `C:\laragon\www\InventoryManagementSystem`
Branch: `main` (single branch, no remotes, no tags, no stashes)

## Stack

- Laravel 12.58.0 (PHP 8.5.5)
- Laravel Breeze (Blade + Tailwind) for auth
- `spatie/laravel-permission` 6.25 for roles
- SQLite for local development (`database/database.sqlite`)
- Vite + Tailwind for frontend assets

## Git state

- 11 commits, all dated 2025-09-08 → 2025-09-15.
- All real feature work is **uncommitted**: 26 modified files + 1 untracked file.
- The uncommitted diff is ~1,637 insertions / ~836 deletions; most of the deletion/insertion churn is `composer.lock`.
- No remotes configured, so nothing has been pushed.
- All 13 migrations have been run against the local SQLite database.

---

## 1. Committed history (scaffolding only)

| Commit | Message | Contents |
|---|---|---|
| `c9b4c6c` | Set up a fresh Laravel app | Laravel skeleton; branch renamed `master` → `main` |
| `e674ad5` | Install Breeze | Breeze auth scaffolding: login/register, profile, dashboard |
| `2762902` | Spatie Permissions and Category | Permission config + migration, `Category` model/migration, `RoleSeeder`, admin test user, generated `_ide_helper` files |
| `575f496` | Migrations Done | 8 domain migrations + 8 models: suppliers, products, stocks, stock_movements, purchase_orders, purchase_items, sales_orders, sales_items |
| `29c34e0` | Models Updated all | `$fillable` filled in on all models |
| `d9b1fb2` | Product Controller Init | `ProductController` skeleton + 4 empty views |
| `de71497` | CategoryController Init | `CategoryController` skeleton |
| `18e1211` | SupplierController Init | `SupplierController` skeleton |
| `e60d873` | StockController init | `StockController` skeleton + 2 empty views |
| `bf150c3` | StockController init2 | More `StockController` methods + 2 empty views |
| `f7861a9` | Others Controller init | `PurchaseOrderController`, `SalesOrderController`, `ReportController` + empty view folders |

The committed state is therefore: database schema, auth, roles/permissions, and empty controller/view stubs. Almost no business logic is committed.

---

## 2. Uncommitted work (the actual features)

### Routing and access control — `routes/web.php`

- New `auth` + `role:admin` middleware group under `/admin`.
- Nested CRUD route groups with prefixes and route names:
  - `admin.categories.*`
  - `admin.suppliers.*`
  - `admin.products.*`
  - `admin.stocks.*`
  - `admin.purchaseorders.*`
- `POST /admin/purchaseorders/{purchaseOrder}/receive` → `PurchaseOrderController@markAsReceived`.
- Verified: `php artisan route:list --path=admin` registers 35 admin routes.

### Controllers

- **`CategoryController`** — `index`, `create`, `store`, `edit`, `destroy` implemented.
- **`SupplierController`** — `index`, `store`, `destroy` implemented.
- **`ProductController`** — `index`, `create`, `store` (validation + auto-creates a `Stock` row with `quantity = 0`, `minimum_quantity = 5`), `show` (route-model binding), `destroy`.
- **`StockController`** — `index` lists stock rows.
- **`PurchaseOrderController`** — `index` (eager-loads supplier, paginates 10), `create` (suppliers + products), `store` (validation + `DB::transaction` creating the order and its items), `markAsReceived` (sets status `received`, attempts to update stock, writes a `StockMovement`).

### Models — relationships

- `Product` → `category()`, `supplier()`
- `Stock` → `product()`
- `PurchaseOrder` → `supplier()`, `items()`
- `PurchaseItem` → `product()`, `purchaseOrder()`

### Views (+531 lines)

- `layouts/app.blade.php` — page title.
- `layouts/navigation.blade.php` — links: Categories, Supplier, Products, Stocks, Purchase Orders.
- New/implemented:
  - categories: `index` (**untracked file**), `create`, `edit`
  - suppliers: `index`, `create`
  - products: `index`, `create`, `show`
  - purchase orders: `index`, `create` (dynamic JS line items)
  - stocks: `index`
- `.env.example` — `APP_NAME='Inventory Management System'`.

### Tooling / environment (separate pass, file dates 2026-05-01)

- `composer.lock` — `composer update` (constraints in `composer.json` unchanged); Spatie 6.21 → 6.25.
- `config/database.php` — `PDO::MYSQL_ATTR_SSL_CA` → `Pdo\Mysql::ATTR_SSL_CA` (required by PHP 8.5).
- `bootstrap/app.php` — Spatie middleware namespace `Middlewares` → `Middleware` (correct for v6).

### Seeded data

- `RoleSeeder` creates roles (`admin`).
- `DatabaseSeeder` creates a factory user and a `test@example.com` user with the `admin` role.

---

## 3. What works today

- Login/registration and role-gated `/admin` area.
- Categories: list, create, delete.
- Suppliers: list, create, delete.
- Products: list, create (with stock row initialised), view, delete.
- Stocks: list (shows product name + quantity).
- Purchase orders: create with multiple line items, list with supplier and status.
- Product detail shows category, supplier, and price.

## 4. What is still stubbed / missing

- `update()` is still `dd()` in `CategoryController`, `SupplierController`, `ProductController`, `PurchaseOrderController`.
- `ProductController@edit` runs `dd($product)`; `products/edit.blade.php` is empty.
- `SupplierController@show` exists but `suppliers/show.blade.php` is empty.
- Purchase order `show`, `edit`, `update`, `destroy` are stubs; corresponding views are empty.
- Stock `create`, `store`, `show`, `edit`, `update`, `destroy` are stubs; corresponding views are empty.
- Sales orders: controller is entirely stubbed (`dd()`), all views empty, no routes registered.
- Reports: controller is a stub, all views empty, no routes registered.
- No tests for the implemented flows.
- The `category index` view is untracked, so a clean clone would not have it.

---

## 5. Known defects (fix before calling the CRUD finished)

1. **PO receive is broken** — `app/Http/Controllers/PurchaseOrderController.php:86`
   `$product->increment('stock', $item->quantity)` targets a `stock` column that does not exist on `products` (stock lives in `stocks.quantity`). Receiving a PO will throw an SQL error.
2. **`StockMovement` reason is dropped** — `PurchaseOrderController.php:92` passes `reason`, but `stock_movements` has no `reason` column and the model does not list it as fillable, so it is silently discarded.
3. **Receive UI is disabled / misnamed** — the button is commented out in `resources/views/purchaseorders/index.blade.php:28-31`, and the route is named `admin.purchaseorders.purchase-orders.receive` (`routes/web.php:86`) while the view references a non-existent `admin.purchaseorders.receive`.
4. **Category edit will 405** — `resources/views/categories/edit.blade.php:14` uses `@method('patch')`, but the route is registered with `Route::put`.
5. **Stock route-model mismatch** — stock routes bind `{product}` but controller methods type-hint `Stock $stock`; implicit binding will not resolve correctly (`routes/web.php:64`, `StockController`).
6. **Unvalidated mass assignment** — `CategoryController@store` and `SupplierController@store` use `$request->all()` with no validation.
7. **Delete can fail or orphan data** — products/suppliers/categories have FK references and no cascade or soft deletes; deleting a referenced product/supplier can fail, and stock rows can be orphaned.
8. **PO item validation is shallow** — only `items` presence/min is validated; `product_id`, `quantity`, and `unit_price` inside each item are not validated.
9. **All feature work is uncommitted**, including the untracked category index view.

---

## 6. Suggested next steps (in order)

1. Fix PO receiving end to end:
   - update the `stocks.quantity` row instead of a non-existent `products.stock`;
   - add/rename the `reason` column on `stock_movements` (or drop the field);
   - re-enable the Receive button, align the route name, and add a confirmation.
2. Finish edit/update flows: implement `update()` for Category, Supplier, Product, PurchaseOrder; build `products/edit`, `suppliers/show`, `purchaseorders/show`, `purchaseorders/edit`.
3. Fix the Category edit form method (`put` vs `patch`) and the stock route/controller binding.
4. Add Form Request validation (or inline validation) for Category/Supplier and nested PO items; prevent negative quantities/prices.
5. Add deletion safety: cascade/restrict stock and purchase items, or soft deletes for products/suppliers/categories.
6. Add low-stock indicators and stock movement history to the stock/product screens.
7. Implement Sales Orders (decrease stock on fulfilment) and Reports (inventory, low stock, purchase/sales logs).
8. Add feature tests for product creation (stock row), PO creation, and PO receiving.
9. Commit the current feature work; consider committing the generated IDE helper files only if the team wants them tracked.

## 7. Useful commands

```bash
php artisan route:list --path=admin
php artisan migrate:status
php artisan db:seed
php artisan serve
npm run dev
```

## 8. Verification notes

- Findings were gathered statically from `git log`, `git diff`, migration files, models, controllers, routes, and Blade views.
- `php artisan route:list --path=admin` was run successfully (35 routes).
- `php artisan migrate:status` shows all 13 migrations as `Ran`.
- The application was not manually exercised in a browser and the test suite was not run.

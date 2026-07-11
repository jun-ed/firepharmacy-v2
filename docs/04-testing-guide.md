# 04 — Testing Guide

How to run the app and manually exercise every built flow, plus how to inspect state.

## Start the app

From `F:\xampp\htdocs\firepharmacy-v2`:

```powershell
# 1. make sure the MySQL80 service is running (Services app, or):
Get-Service MySQL80

# 2. build assets once (or run the watcher in a second terminal)
npm run build          # one-off production build
# npm run dev          # OR live-rebuild watcher

# 3. start the web server
& "F:\xampp\php\php.exe" artisan serve
```

Open **http://localhost:8000**. Stop the server with `Ctrl+C`.

If pages look unstyled, assets aren't built — run `npm run build`. If you changed `.env`/config, run `php artisan config:clear`.

## Seeded test accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@firepharmacy.in` | `ChangeMe#2026` |
| Pharmacist | `pharmacist@firepharmacy.in` | `ChangeMe#2026` |
| Customer | register your own at `/register` | — |

## Manual test flows (what to click, what to expect)

### 1. Browse & search (guest)
- `http://localhost:8000/` → hero, category tiles, "Popular right now" grid.
- `http://localhost:8000/catalog` → 12 products, filters sidebar.
- Filter **Type → Prescription** (or visit `/catalog?rx=1`) → only the 4 Rx products, each showing the amber **"Prescription required"** badge.
- Filter **Type → OTC** (`/catalog?rx=0`) → only non-Rx products.
- Search box "Paracetamol" (`/catalog?q=Paracetamol`) → matches by name/composition.
- Sort by price low/high → order changes.

### 2. Product detail
- Click any product, e.g. `http://localhost:8000/product/paracetamol-500mg`.
- Expect: price + MRP strikethrough + discount %, composition/dosage/schedule table, stock status, "You may also like" row. Rx products show the prescription notice.

### 3. Cart (works as guest)
- On a product or card, click **Add to cart** → redirected back with "Added to your cart", header cart badge increments.
- `http://localhost:8000/cart` → line items, change quantity → **Update**, **Remove**, order summary subtotal. If a cart item is Rx, an amber prescription notice appears.

### 4. Register / login
- `/register` → create a customer; you're logged in and land on home. A `customer` role is assigned.
- Log out (account menu, top-right) → `/login` → log back in.
- Wrong password → inline validation error.

### 5. Account area (logged-in customer)
- Account menu → **My orders** (`/account/orders`) and **My prescriptions** (`/account/prescriptions`). Empty states show until checkout is built.

### 6. Admin dashboard (staff only)
- Log in as `admin@firepharmacy.in` → redirected to `/admin`.
- Expect KPI cards (orders, revenue, **Rx pending review**, products, low stock) + "Recent orders" and "Prescriptions awaiting review" panels.
- Log in as a **customer** and visit `/admin` → **403** (blocked by the `staff` middleware). Correct behaviour.

## Route reference

List every route:

```powershell
& "F:\xampp\php\php.exe" artisan route:list --except-vendor
```

Current routes: `/` (home), `/catalog`, `/product/{slug}`, `/cart` (+ `/cart/add|update|remove`), `/login`, `/register`, `/logout`, `/account/orders`, `/account/prescriptions`, `/admin`, `/contact`, `/page/{slug}`.

## Inspecting state

**Database (MySQL client):**
```powershell
& "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u fp_app -p firepharmacy
#   SELECT COUNT(*) FROM tbl_Products;
#   SELECT sOrderNumber, sOrderStatus, dTotal FROM tbl_Orders;
```

**Tinker (app context):**
```powershell
& "F:\xampp\php\php.exe" artisan tinker
#   >>> App\Models\Product::where('bRequiresPrescription', true)->count();
#   >>> App\Models\User::first()->getRoleNames();
```

**Logs:** `storage/logs/laravel.log` (errors, with full stack traces while `APP_DEBUG=true`).

## Automated tests (pending)

The Laravel test scaffold exists (`tests/`, `phpunit.xml`) but feature/service tests are **not written yet** — a tracked next-phase item. When added, run:

```powershell
& "F:\xampp\php\php.exe" artisan test
```

Planned coverage: service-layer logic (cart totals, coupon math, stock decrement on checkout, prescription gating) and key HTTP flows (guest→cart→checkout, admin authorization).

## Troubleshooting

| Symptom | Fix |
|---------|-----|
| 500 on every page | Check `storage/logs/laravel.log`; often a view/component path or `.env` issue. |
| Unstyled pages | `npm run build` (assets not compiled). |
| "Unable to locate component [layouts.app]" | Layouts must live in `resources/views/components/layouts/`. |
| DB connection refused | `MySQL80` service not running, or wrong creds in `.env`. |
| Config changes ignored | `php artisan config:clear`. |

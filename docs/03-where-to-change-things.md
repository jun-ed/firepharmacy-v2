# 03 — Where to Change Things

A task-oriented map: "I want to change X → edit these exact files." Follow the naming convention in [`../app/CLAUDE.md`](../app/CLAUDE.md).

---

## Add a new field to a product (e.g. `sBrandColor`)

1. **Migration** — add a new migration (don't edit an applied one):
   `database/migrations/2026_xx_xx_add_brandcolor_to_products.php` → `Schema::table('tbl_Products', fn($t) => $t->string('sBrandColor')->nullable());`
   then `php artisan migrate`.
2. **Model** — `app/Models/Product.php`: add `'sBrandColor'` to `$fillable` (and `$casts` if boolean/decimal/date).
3. **Views** — surface it where products render:
   - card: `resources/views/components/product-card.blade.php`
   - detail page: `resources/views/pages/product.blade.php`
4. **CSV import** — add the column to the importer template/mapping when that feature lands (planned `app/Imports/ProductsImport.php`).

## Add a new page (e.g. `/faq`)

1. **Route** — `routes/web.php`: `Route::get('/faq', [PageController::class, 'show'])` **or** a dedicated controller.
2. **Controller** — reuse `app/Http/Controllers/PageController.php` for static content, or make a new one for dynamic pages.
3. **View** — `resources/views/pages/content/faq.blade.php` (static pages auto-resolve via `PageController@show`, which looks up `pages.content.{slug}`).
4. **Link it** — add to the footer in `resources/views/components/layouts/app.blade.php`.

## Change the theme colours / fonts (Clinical Trust palette)

- **`resources/css/app.css`** — edit the `@theme { … }` block: `--color-primary-*` (deep blue), `--color-accent-*` (teal), `--font-sans`.
- Rebuild assets: `npm run build` (or keep `npm run dev` running).
- Colours are used as Tailwind utilities (`bg-primary-600`, `text-accent-700`) across components — no other file needs editing.

## Change shipping fee / free-delivery threshold / default GST

- **Static defaults:** `config/firepharmacy.php` → `orders.default_shipping_fee`, `orders.free_delivery_threshold`, `orders.default_gst_rate`.
- **Runtime-editable (no deploy):** store in `tbl_Settings` via `App\Models\Setting::Put('key', value)` and read with `Setting::Get('key', default)`.
- Per-pincode delivery fee/ETA live on `tbl_ServiceablePincodes` rows.

## Add or change a role / permission

1. **Permission name + role mapping** — `app/Support/Permissions.php` (constants + `All()` + `ForRole()`).
2. **Role name** — `app/Enums/RoleName.php` (add a case; add to `StaffRoles()` if it should reach the admin panel).
3. **Re-seed** — `php artisan db:seed --class=RolePermissionSeeder`.
4. **Enforce** — gate routes with `->middleware('permission:your.permission')` or Blade `@can('your.permission')`.

## Add a new order status

- **`app/Enums/OrderStatus.php`** — add a case + its `Label()` and `Color()` (and `IsTerminal()` if it ends the lifecycle). The DB column `sOrderStatus` is a plain string cast to this enum, so no migration is needed.
- Same pattern for `PaymentStatus`, `PrescriptionStatus`, `DrugSchedule`, `CouponType` in `app/Enums/`.

## Set / rotate Razorpay keys

- **`.env`** — `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_WEBHOOK_SECRET` (use **test** keys locally, live keys only in production).
- Read via `config/firepharmacy.php` → `razorpay.*`. After editing `.env`, run `php artisan config:clear`.

## Add an item to the admin sidebar

- **`resources/views/components/layouts/admin.blade.php`** — add a link inside `<nav>`. Wrap it in `@if (Route::has('admin.x.index'))` + `@can('permission')` so it only shows when the route exists and the user is allowed.

## Change cart behaviour

- **`app/Services/CartService.php`** — all cart logic (resolve cart, add/update/remove, totals, guest→user merge, prescription detection). Controllers just call it.
- The header badge count comes from `CartService::Count()`, rendered in `components/layouts/app.blade.php`.

## Change the seeded admin credentials / password policy

- **`database/seeders/StaffUserSeeder.php`** — emails + `TEMP_PASSWORD`. (For real deployments, change the password after first login rather than committing a new one.)
- Password rules on registration: `app/Http/Controllers/Auth/RegisterController.php` (`Password::defaults()`).

## Change which drug schedules are blocked

- **`config/firepharmacy.php`** → `excluded_schedules` (Schedule X is excluded by design).
- The allowed set is also enforced by the `sDrugSchedule` enum column in `tbl_Products` (`none/H/H1`) and `app/Enums/DrugSchedule.php`.

---

## Adding a brand-new feature (the standard pattern)

To keep features isolated and future-proof, follow this recipe (used everywhere in the app):

1. **Model(s)** in `app/Models/` (+ migration in `database/migrations/`).
2. **Service** in `app/Services/YourFeatureService.php` — put the logic here, methods in PascalCase, dependencies injected via the constructor (`m_` member vars).
3. **Controller** in `app/Http/Controllers/` — thin; validate (a `FormRequest` in `app/Http/Requests/` for anything non-trivial) and call the service.
4. **Route** in `routes/web.php` with the right middleware.
5. **View(s)** in `resources/views/` using the existing components (`x-button`, `x-badge`, `x-rupee`, layouts).
6. **Authorization** — a Policy in `app/Policies/` or a `@can`/`permission:` gate.
7. **(Cross-feature effects)** — fire a domain event (`app/Events/`) with a listener (`app/Listeners/`) instead of calling another feature directly (e.g. `OrderPlaced` → generate invoice → later, send WhatsApp). This keeps additions from touching existing code.

> Interfaces at real swap points: e.g. a future `App\Contracts\PaymentGateway` implemented by `RazorpayGateway` — callers depend on the interface so the gateway can change without touching them.

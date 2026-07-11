# 01 — Technical Overview

## What this app is

FirePharmacy is a server-rendered **Laravel 12 monolith** for selling prescription (Rx) and over-the-counter (OTC) medicines online, with pharmacist review of prescriptions and pincode-based delivery. It is a ground-up rewrite of the old vanilla-PHP MVP.

## Stack

| Layer | Technology |
|-------|-----------|
| Language / framework | PHP 8.2, **Laravel 12** |
| Database | **MySQL 8** (InnoDB, utf8mb4) |
| UI | **Blade** templates + **Livewire 4** + **Tailwind CSS v4** (Vite build) |
| Auth | Laravel session/cookie auth (web) + **Sanctum** tokens (reserved for a future mobile API) |
| Access control | **spatie/laravel-permission** (roles & permissions) |
| Payments | **razorpay/razorpay** SDK (integration pending) |
| CSV import/export | **maatwebsite/excel** |
| PDF (invoices) | **barryvdh/laravel-dompdf** |
| Social login | **laravel/socialite** (Google — optional, reserved) |

All packages are MIT/open-source. The only recurring costs are Razorpay fees and hosting. Runs on Hostinger shared/VPS (no Node needed at runtime — Tailwind is built locally and the compiled CSS is deployed).

## Architecture — layered monolith

Requests flow through clearly separated layers so features stay isolated and testable:

```
HTTP request
   │
routes/web.php                     ← URL → controller mapping
   │
app/Http/Controllers/*             ← THIN: validate input, call a service, return a view
   │
app/Http/Requests/*  (validation)  app/Policies/* (authorization)
   │
app/Services/*                     ← BUSINESS LOGIC lives here (OOP, one job per class)
   │
app/Models/*  (Eloquent)           ← data + relationships (tbl_* tables)
   │
MySQL
   │
resources/views/*  (Blade)         ← presentation only, no business rules
```

**Key principle:** controllers and Blade views never contain business rules. Anything non-trivial (cart math, checkout, prescription review, coupons) belongs in a `Service` class. This keeps one feature's change from breaking another and makes the same logic reusable by a future mobile API.

### Directory map (the parts you'll touch)

```
firepharmacy-v2/
├── app/
│   ├── Enums/                 # OrderStatus, PaymentStatus, PrescriptionStatus, DrugSchedule, CouponType, RoleName
│   ├── Http/
│   │   ├── Controllers/       # HomeController, CatalogController, ProductController, CartController,
│   │   │   ├── Auth/          #   LoginController, RegisterController
│   │   │   ├── Account/       #   AccountController (orders, prescriptions)
│   │   │   └── Admin/         #   DashboardController
│   │   └── Middleware/        # EnsureStaff (admin-panel gate)
│   ├── Models/                # 21 Eloquent models (User, Product, Order, Cart, Prescription, …)
│   ├── Services/              # CartService (more services added as features land)
│   └── Support/               # Permissions (permission registry)
├── config/
│   ├── firepharmacy.php       # app settings: pharmacy identity, Razorpay, order/GST defaults, excluded schedules
│   ├── filesystems.php        # includes the private 'prescriptions' disk
│   └── permission.php         # spatie config
├── database/
│   ├── migrations/            # schema (see doc 02)
│   └── seeders/               # roles/permissions, staff users, sample catalog, pincodes
├── resources/
│   ├── css/app.css            # Tailwind + "Clinical Trust" design tokens (@theme)
│   └── views/
│       ├── components/        # reusable Blade components (button, badge, product-card, trust-badges, rupee, rx-badge)
│       │   └── layouts/       # app (customer), admin, guest (auth) shells
│       ├── pages/             # home, catalog, product, cart, contact, content/* (policies)
│       ├── auth/              # login, register
│       ├── account/           # orders, prescriptions
│       └── admin/             # dashboard
└── routes/web.php             # all web routes
```

## Worked example — the add-to-cart request

Follow the layers end to end:

1. **View** — `resources/views/components/product-card.blade.php` renders a small form: `POST` to `route('cart.add')` with a hidden `nProductID`.
2. **Route** — `routes/web.php` maps `POST /cart/add` → `CartController@add`.
3. **Controller** — `app/Http/Controllers/CartController.php@add` validates the input (`exists:tbl_Products,id`) and delegates to the injected `CartService`.
4. **Service** — `app/Services/CartService.php@AddItem` resolves the visitor's cart (`tbl_Carts`, keyed by user id or guest session token), clamps quantity to stock, and upserts a `tbl_CartItems` row.
5. **Redirect** — controller returns `back()->with('status', …)`; the header cart badge (rendered in `components/layouts/app.blade.php` via `CartService::Count()`) now shows the new count.

Every other feature follows this same shape.

## Authentication & access control

- **Web sessions, not JWT.** Login uses `Auth::attempt()` (`LoginController`), storing an httpOnly session cookie with CSRF protection. This is the secure default for a server-rendered app.
- **Roles/permissions** via spatie. One `users` table holds everyone; a user's capabilities come from assigned roles:
  - `customer` (default on registration) · `admin` (all permissions) · `pharmacist` (prescription review + orders) · `store_manager`, `delivery_agent` (reserved).
- **Route gating:** the admin area uses `->middleware(['auth','staff'])`; `staff` = `app/Http/Middleware/EnsureStaff.php`, which checks `User::IsStaff()`. Fine-grained UI checks use `@can('permission.name')` in Blade.
- **Future mobile API:** add `routes/api.php` with Sanctum bearer-token auth that calls the same `Service` classes — no rewrite.

## Naming convention — Hungarian / MFC (house style)

Applied to **our** tables/columns and PHP variables (not framework/vendor tables):

- **Type prefixes:** `s` string · `n` int (incl. IDs/FKs, e.g. `nUserID`) · `b` bool (`bRequiresPrescription`) · `d` decimal/money (`dTotal`) · `dt` datetime (`dtReviewedAt`) · `j` JSON (`jRawResponse`).
- **Scope prefixes:** member vars in plain classes = `m_` (`m_oCart`); locals = `l` (`lsName`, `lnCount`, `laItems`); parameters = type prefix only (`$nProductID`).
- **Tables:** `tbl_` + PascalCase plural (`tbl_Orders`). Each model sets `protected $table` and names FKs explicitly on relationships.
- **Methods:** **PascalCase** for our methods (`AddItem()`, relationship `User()`); **camelCase only** where the framework calls by name (`index`, `store`, `mount`, `render`, `boot`).
- **Framework tables keep defaults:** `users`, `sessions`, `roles`, `permissions`, `personal_access_tokens`, and the magic columns `id`, `created_at`, `updated_at`, `deleted_at`, `remember_token`.

Full legend: [`../app/CLAUDE.md`](../app/CLAUDE.md).

## Compliance guardrails (built in — do not remove)

- **Pharmacist approval gate:** Rx orders must be reviewed before dispatch; `tbl_Prescriptions` records `nReviewedBy` + `dtReviewedAt` (audit trail).
- **Schedule X excluded:** `config/firepharmacy.php` `excluded_schedules` + the `sDrugSchedule` enum only allows `none/H/H1`.
- **Private prescription storage:** the `prescriptions` disk (`config/filesystems.php`) is non-public; files served only via signed URLs.
- **GST invoices** on paid orders (dompdf) — pending with checkout.
- **Policy pages** (privacy/terms/refund/shipping) exist at `/page/{slug}` — placeholder text, needs legal review.

## What's built vs pending

**Built & verified running:** storefront (home, catalog + search/category/Rx filters, product detail), cart, session auth, customer account pages, admin dashboard with KPIs, full 30-table schema, RBAC, sample data, design system.

**Pending (next phases):** checkout + Razorpay, prescription upload + pharmacist review screens, admin CRUD (products with CSV import, orders, coupons), automated Pest/PHPUnit tests, email/notifications.

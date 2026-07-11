# FirePharmacy v2 — Project Guide

Full online pharmacy (Rx + OTC + health products) with statewide/multi-city delivery in India.
Rewrite of the old MVP (`../FirePharmacy_03`). Server-rendered **Laravel 12 monolith**.

## Stack
- **PHP 8.2** (`F:\xampp\php\php.exe`), **Laravel 12**, **MySQL 8** (service `MySQL80`, db `firepharmacy`, user `fp_app`)
- **Livewire 4** + **Blade** + **Tailwind CSS** (Vite build)
- Packages: spatie/laravel-permission (RBAC), laravel/socialite (Google login), laravel/sanctum (future mobile API), maatwebsite/excel (CSV import/export), barryvdh/laravel-dompdf (GST invoices), razorpay/razorpay (payments)

## How to run (Windows, XAMPP on F: drive)
```
# from F:\xampp\htdocs\firepharmacy-v2
& "F:\xampp\php\php.exe" artisan serve            # http://localhost:8000
npm run dev                                        # Vite (or `npm run build` for prod CSS)
& "F:\xampp\php\php.exe" artisan migrate --seed
```
Composer: `& "F:\xampp\php\php.exe" "F:\xampp\php\composer.phar" <cmd>`

## Architecture (loose coupling, OOP, feature isolation)
- **Thin controllers / Livewire components** → business logic lives in `app/Services` (+ `app/Actions`).
- **Interfaces at real seams**: `App\Contracts\PaymentGateway` → `App\Services\Payments\RazorpayGateway`.
- **Domain events** for cross-feature effects (e.g. `OrderPlaced` → invoice, later notifications) so adding behavior never edits existing code.
- **Form Requests** for validation, **Policies** for authorization. No business rules in views.
- Keep every unit single-responsibility so one feature changing can't break another.

## Naming convention — Hungarian / MFC (STRICT — see below)
See `app/CLAUDE.md` for the full legend. Summary: our DB tables `tbl_PascalCase`; columns/vars carry type prefixes (`s`/`n`/`b`/`d`/`dt`/`j`); member vars `m_`, locals `l`; **methods PascalCase for our own code, camelCase only where the framework calls by name**. Framework/vendor tables keep default names.

## Compliance guardrails (do not remove)
- Pharmacist must approve any Rx order before dispatch (audit trail: who/when).
- Schedule X drugs excluded from catalog.
- Prescriptions on a **private** disk, served via signed URLs only.
- GST invoices on paid orders.

## Roles (spatie): customer, admin, pharmacist (+ reserved store_manager, delivery_agent)

## Roadmap / full schema: `C:\Users\Jug\.claude\plans\i-m-planning-on-redesigning-kind-iverson.md`

## Git: `main` = stable, `develop` = active work, `feature/*` merged into develop.

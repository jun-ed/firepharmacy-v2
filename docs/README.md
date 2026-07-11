# FirePharmacy v2 — Documentation

Technical handbook for the FirePharmacy online-pharmacy web app (Laravel 12 monolith).
Rewrite of the old MVP (`../FirePharmacy_03`) into a full Rx + OTC pharmacy store.

## Documentation index

| Doc | What it covers |
|-----|----------------|
| [01 — Technical overview](01-technical-overview.md) | Stack, architecture/layers, directory map, request lifecycle, auth, naming convention, compliance guardrails, build status |
| [02 — Database & migrations](02-database-and-migrations.md) | DB connection, migration files & tables, seeders, exact SQL/commands, fresh-machine setup |
| [03 — Where to change things](03-where-to-change-things.md) | Precise file locations for common edits (add a field, page, role, colour, fee, etc.) |
| [04 — Testing guide](04-testing-guide.md) | How to run and manually test every flow, routes reference, DB spot-checks |

Also see the in-code guides: [`../CLAUDE.md`](../CLAUDE.md) (root), [`../app/CLAUDE.md`](../app/CLAUDE.md) (backend), [`../resources/CLAUDE.md`](../resources/CLAUDE.md) (frontend).

---

## 60-second quick start (Windows, XAMPP on F: drive)

```powershell
# 1. Ensure MySQL80 service is running (it holds the `firepharmacy` database)

# 2. From the project root:
cd F:\xampp\htdocs\firepharmacy-v2

# 3. (first time only) install deps + build assets
& "F:\xampp\php\php.exe" "F:\xampp\php\composer.phar" install
npm install
npm run build

# 4. (first time only) create tables + seed sample data
& "F:\xampp\php\php.exe" artisan migrate --seed

# 5. Run it
& "F:\xampp\php\php.exe" artisan serve      # http://localhost:8000
npm run dev                                 # (optional) live asset rebuild
```

Open **http://localhost:8000**.

## Seeded test accounts

| Role | Email | Password | Notes |
|------|-------|----------|-------|
| Admin | `admin@firepharmacy.in` | `ChangeMe#2026` | Full admin panel; must change password on first login |
| Pharmacist | `pharmacist@firepharmacy.in` | `ChangeMe#2026` | Prescription review + orders only |
| Customer | *register your own* | — | Sign up at `/register` |

> ⚠️ These are development seeds. Change them before any real deployment (see [03 — Where to change things](03-where-to-change-things.md)).

## Toolchain (this machine)

| Tool | Path / version |
|------|----------------|
| PHP | `F:\xampp\php\php.exe` — 8.2.12 (not on PATH; use full path) |
| Composer | `F:\xampp\php\composer.phar` — run as `php composer.phar …` |
| MySQL | Windows service `MySQL80` — 8.0.36, port 3306 |
| Node / npm | v24.x / 11.x (on PATH) |
| Git | 2.44 (on PATH) — `gh` CLI **not** installed |

## Project status (snapshot)

**Built & running:** storefront (home, catalog + filters, product), cart (add/update/remove), session auth (register/login), customer account (orders, prescriptions), admin dashboard, full DB schema, RBAC, sample catalog, Clinical Trust design system.

**Pending:** checkout + Razorpay, prescription upload + pharmacist review UI, admin CRUD (products + CSV import, orders, coupons), automated tests. See the roadmap in `C:\Users\Jug\.claude\plans\`.

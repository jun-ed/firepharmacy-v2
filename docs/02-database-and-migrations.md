# 02 — Database & Migrations

Everything about the schema: where it lives, how to create it from scratch, and how to reset it.

## Connection

Configured in **`.env`** (read by `config/database.php`, connection `mysql`):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=firepharmacy
DB_USERNAME=fp_app
DB_PASSWORD="FpLocal#Dev2026"
```

- Server: local **MySQL 8** (Windows service `MySQL80`, port 3306).
- Database: **`firepharmacy`** (utf8mb4 / utf8mb4_unicode_ci).
- App user: **`fp_app`** (dedicated, not root).

> `.env` is git-ignored (never committed). `.env.example` holds the same keys without secrets.

## One-time server setup (create DB + app user)

Run once with the MySQL root account (this is exactly what was used to provision this machine):

```sql
CREATE DATABASE IF NOT EXISTS firepharmacy
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'fp_app'@'localhost' IDENTIFIED BY 'FpLocal#Dev2026';
GRANT ALL PRIVILEGES ON firepharmacy.* TO 'fp_app'@'localhost';
FLUSH PRIVILEGES;
```

Run it from the MySQL client:

```powershell
& "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u root -p
# then paste the SQL above
```

> On a production/Hostinger DB, create the database + user from the hosting panel instead, and put those credentials in the server's `.env`. Use a strong unique password there.

## Migrations — where they live and what they create

All migrations are in **`database/migrations/`**. Laravel runs them in filename (timestamp) order. Our custom tables use the `tbl_` prefix and Hungarian columns; framework/vendor tables keep default names.

| Migration file | Tables created |
|----------------|----------------|
| `0001_01_01_000000_create_users_table.php` | `users` (extended: `phone`, `phone_verified_at`, `is_active`, `must_change_password`, soft deletes), `password_reset_tokens`, `sessions` |
| `0001_01_01_000001_create_cache_table.php` | `cache`, `cache_locks` |
| `0001_01_01_000002_create_jobs_table.php` | `jobs`, `job_batches`, `failed_jobs` |
| `2026_07_11_191953_create_permission_tables.php` | `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` (spatie) |
| `2026_07_11_191955_create_personal_access_tokens_table.php` | `personal_access_tokens` (Sanctum) |
| `2026_07_12_000001_create_catalog_tables.php` | `tbl_Pharmacies`, `tbl_Categories`, `tbl_Manufacturers`, `tbl_Products`, `tbl_ProductImages` |
| `2026_07_12_000002_create_customer_tables.php` | `tbl_Addresses`, `tbl_SocialAccounts` |
| `2026_07_12_000003_create_coupon_tables.php` | `tbl_Coupons` |
| `2026_07_12_000004_create_cart_tables.php` | `tbl_Carts`, `tbl_CartItems` |
| `2026_07_12_000005_create_commerce_tables.php` | `tbl_Orders`, `tbl_OrderItems`, `tbl_OrderStatusHistories`, `tbl_CouponUsages`, `tbl_Payments`, `tbl_Refunds`, `tbl_Prescriptions` |
| `2026_07_12_000006_create_ops_tables.php` | `tbl_ServiceablePincodes`, `tbl_ContactMessages`, `tbl_Settings` |

**Ordering matters** because of foreign keys: catalog (pharmacies/categories/manufacturers) → customers (addresses) → coupons → cart → commerce (orders reference addresses/coupons; payments/prescriptions reference orders) → ops. If you add a table that references `tbl_Orders`, give it a later timestamp.

## Our tables at a glance (with key relationships)

| Table | Purpose | Notable columns / FKs |
|-------|---------|-----------------------|
| `tbl_Pharmacies` | Dispensing store(s) | one default row; `nPharmacyID` FKs elsewhere enable multi-store later |
| `tbl_Categories` | Product categories | self-FK `nParentID` |
| `tbl_Manufacturers` | Drug makers | — |
| `tbl_Products` | Catalog | `nCategoryID`, `nManufacturerID`, `bRequiresPrescription`, `sDrugSchedule`(none/H/H1), `dMRP`, `dSellingPrice`, `nStockQuantity`; soft deletes |
| `tbl_ProductImages` | Gallery | `nProductID` |
| `tbl_Addresses` | Customer addresses | `nUserID` |
| `tbl_SocialAccounts` | OAuth logins | `nUserID`, unique(`sProvider`,`sProviderUserID`) |
| `tbl_Carts` / `tbl_CartItems` | Cart | user- or session-keyed; `nCartID`+`nProductID` unique |
| `tbl_Coupons` / `tbl_CouponUsages` | Discounts | `sType`(percent/fixed); usage links `nCouponID`,`nUserID`,`nOrderID` |
| `tbl_Orders` | Orders | `nUserID`, `nAddressID`, `jAddressSnapshot`, `sPaymentStatus`, `sOrderStatus`, money columns |
| `tbl_OrderItems` | Line items | `nOrderID`, `nProductID`, snapshot name/price/tax |
| `tbl_OrderStatusHistories` | Status audit trail | `nOrderID`, `nChangedBy` |
| `tbl_Prescriptions` | Rx + review gate | `nUserID`, `nOrderID`, `sStatus`, `nReviewedBy`, `dtReviewedAt` |
| `tbl_Payments` / `tbl_Refunds` | Razorpay records | `nOrderID`; raw gateway response in `jRawResponse` |
| `tbl_ServiceablePincodes` | Delivery coverage | `sPincode`, fee/eta, COD flag |
| `tbl_ContactMessages` | Contact form | `bIsRead` |
| `tbl_Settings` | Runtime config | `sKey`/`jValue` |

## Running migrations & seeders (exact commands)

From `F:\xampp\htdocs\firepharmacy-v2` (PHP is not on PATH — use the full path):

```powershell
# create all tables
& "F:\xampp\php\php.exe" artisan migrate

# create tables AND load sample data
& "F:\xampp\php\php.exe" artisan migrate --seed

# run seeders only (tables already exist)
& "F:\xampp\php\php.exe" artisan db:seed

# check what's applied
& "F:\xampp\php\php.exe" artisan migrate:status

# DANGER: drop everything and rebuild + reseed (wipes all data)
& "F:\xampp\php\php.exe" artisan migrate:fresh --seed
```

## Seeders — where they live and what they insert

All in **`database/seeders/`**. `DatabaseSeeder.php` calls them in this order:

| Seeder | Inserts |
|--------|---------|
| `RolePermissionSeeder.php` | 10 permissions + 5 roles (customer/admin/pharmacist/store_manager/delivery_agent) and attaches default permissions per role. Idempotent. |
| `PharmacySeeder.php` | The single default pharmacy row (from `config/firepharmacy.php`). |
| `StaffUserSeeder.php` | `admin@firepharmacy.in` + `pharmacist@firepharmacy.in`, both with temp password `ChangeMe#2026` and `must_change_password = true`. |
| `CatalogSeeder.php` | 7 categories, 5 manufacturers, 12 sample products (4 of them Rx). |
| `PincodeSeeder.php` | 4 serviceable Maharashtra pincodes. |

Permissions and role→permission mapping are defined in code at **`app/Support/Permissions.php`** and **`app/Enums/RoleName.php`** — edit there, then re-run `db:seed`.

## Fresh setup on a new machine (summary)

1. Install PHP 8.2+, Composer, Node, MySQL 8.
2. Clone the repo, `composer install`, `npm install`.
3. `copy .env.example .env`, then set the DB credentials + `APP_KEY` (`php artisan key:generate`).
4. Create the DB + user (SQL above).
5. `php artisan migrate --seed`.
6. `npm run build` (or `npm run dev`).
7. `php artisan serve`.

## Inspecting data directly (MySQL client)

```powershell
& "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u fp_app -p firepharmacy
# e.g.  SELECT sName, dSellingPrice, bRequiresPrescription FROM tbl_Products;
```

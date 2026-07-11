# Backend Guide (`app/`)

Domain-layered Laravel backend. Keep controllers/Livewire thin; put logic in Services/Actions.

## Layout
- `Models/` — Eloquent models. Each of OUR models sets `protected $table = 'tbl_...'` and names FKs explicitly.
- `Services/` — business logic, one responsibility per class (e.g. `CartService`, `CheckoutService`, `PrescriptionReviewService`, `CouponService`, `ServiceabilityService`).
- `Actions/` — discrete single-use-case operations when a full service is overkill.
- `Contracts/` — interfaces at swap points (e.g. `PaymentGateway`).
- `Services/Payments/` — `RazorpayGateway implements PaymentGateway`.
- `Http/Controllers/` — thin; delegate to services.
- `Http/Requests/` — validation (FormRequest).
- `Livewire/` — reactive UI components (customer + admin).
- `Policies/` — authorization per model.
- `Events/` + `Listeners/` — cross-feature effects (`OrderPlaced` → `GenerateInvoice`).
- `Enums/` — PHP enums for statuses (OrderStatus, PaymentStatus, PrescriptionStatus, DrugSchedule).

## Hungarian / MFC naming legend (STRICT)
**Type prefixes** (DB columns, member vars, locals):
`s` string/enum · `n` int incl. IDs/FKs (`nUserID`) · `b` bool (+Is/Has/Requires: `bRequiresPrescription`) · `d` decimal/money (`dTotal`) · `dt` datetime (`dtReviewedAt`) · `j` JSON (`jRawResponse`).

**Scope prefixes:** member vars in plain PHP classes = `m_` (`m_nStock`); locals = `l` (`lsName`, `lnCount`, `laItems`); parameters = type prefix only (`$sNote`, `$nOrderID`). **Do NOT** prefix Eloquent model attributes with `m_` — the attribute name IS the column (e.g. `$order->dTotal`).

**Tables:** `tbl_` + PascalCase plural (`tbl_Orders`, `tbl_OrderItems`).
**Classes/files:** PascalCase (= class name).
**Methods:** PascalCase for our methods (`ApprovePrescription()`, relationship `User()`); **camelCase only where the framework calls the method by name** — controller resource actions (`index`,`store`,`update`,`destroy`,`show`), Livewire lifecycle (`mount`,`render`,`updated*`,`hydrate`), `boot()`/`booted()`, event/queue `handle()`.
**Constants:** UPPER_SNAKE_CASE.

**Framework/vendor scope:** Hungarian applies to OUR tables/columns only. Keep default names for `users`, `sessions`, `password_reset_tokens`, `personal_access_tokens`, spatie `roles`/`permissions`/pivots, and the magic columns `id`, `created_at`, `updated_at`, `deleted_at`, `remember_token` on every table (including ours).

## Example
```php
class Order extends Model
{
    protected $table = 'tbl_Orders';
    protected $fillable = ['nUserID', 'dTotal', 'sOrderStatus', 'bRequiresPrescription'];
    protected $casts = ['bRequiresPrescription' => 'boolean', 'dTotal' => 'decimal:2',
        'sOrderStatus' => OrderStatus::class];

    public function User() { return $this->belongsTo(User::class, 'nUserID'); }   // our method → PascalCase
    public function Items() { return $this->hasMany(OrderItem::class, 'nOrderID'); }
}
```

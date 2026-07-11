<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\RoleName;

/**
 * Central registry of permission names and the default role→permission map,
 * consumed by the RolePermissionSeeder. Keeping it here (not in migrations)
 * lets us add capabilities without schema changes.
 */
final class Permissions
{
    public const PRODUCTS_MANAGE      = 'products.manage';
    public const PRODUCTS_IMPORT      = 'products.import';
    public const ORDERS_MANAGE        = 'orders.manage';
    public const PRESCRIPTIONS_REVIEW = 'prescriptions.review';
    public const COUPONS_MANAGE       = 'coupons.manage';
    public const PINCODES_MANAGE      = 'pincodes.manage';
    public const REPORTS_VIEW         = 'reports.view';
    public const SETTINGS_MANAGE      = 'settings.manage';
    public const STAFF_MANAGE         = 'staff.manage';
    public const PHARMACIES_MANAGE    = 'pharmacies.manage';

    /** Every permission the app knows about. */
    public static function All(): array
    {
        return [
            self::PRODUCTS_MANAGE,
            self::PRODUCTS_IMPORT,
            self::ORDERS_MANAGE,
            self::PRESCRIPTIONS_REVIEW,
            self::COUPONS_MANAGE,
            self::PINCODES_MANAGE,
            self::REPORTS_VIEW,
            self::SETTINGS_MANAGE,
            self::STAFF_MANAGE,
            self::PHARMACIES_MANAGE,
        ];
    }

    /** Default permission set granted to each role. */
    public static function ForRole(RoleName $role): array
    {
        return match ($role) {
            RoleName::Admin => self::All(),
            RoleName::Pharmacist => [
                self::PRESCRIPTIONS_REVIEW,
                self::ORDERS_MANAGE,
            ],
            default => [],
        };
    }
}

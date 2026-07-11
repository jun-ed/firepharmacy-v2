<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Application roles (spatie/laravel-permission). store_manager and delivery_agent
 * are reserved for later phases; wiring them up is config-only, no schema change.
 */
enum RoleName: string
{
    case Customer      = 'customer';
    case Admin         = 'admin';
    case Pharmacist    = 'pharmacist';
    case StoreManager  = 'store_manager';   // reserved (Phase 2+)
    case DeliveryAgent = 'delivery_agent';  // reserved (Phase 2+)

    public function Label(): string
    {
        return match ($this) {
            self::Customer      => 'Customer',
            self::Admin         => 'Administrator',
            self::Pharmacist    => 'Pharmacist',
            self::StoreManager  => 'Store manager',
            self::DeliveryAgent => 'Delivery agent',
        };
    }

    /** Staff roles that may access the admin panel. */
    public static function StaffRoles(): array
    {
        return [self::Admin->value, self::Pharmacist->value, self::StoreManager->value];
    }
}

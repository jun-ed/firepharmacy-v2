<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Lifecycle of an order. Rx orders pass through rx_pending until a pharmacist
 * approves (rx_approved) or rejects (rx_rejected) the prescription.
 */
enum OrderStatus: string
{
    case Placed     = 'placed';
    case RxPending  = 'rx_pending';
    case RxApproved = 'rx_approved';
    case RxRejected = 'rx_rejected';
    case Packed     = 'packed';
    case Shipped    = 'shipped';
    case Delivered  = 'delivered';
    case Cancelled  = 'cancelled';

    /** Human-readable label for the UI. */
    public function Label(): string
    {
        return match ($this) {
            self::Placed     => 'Placed',
            self::RxPending  => 'Prescription review',
            self::RxApproved => 'Prescription approved',
            self::RxRejected => 'Prescription rejected',
            self::Packed     => 'Packed',
            self::Shipped    => 'Shipped',
            self::Delivered  => 'Delivered',
            self::Cancelled  => 'Cancelled',
        };
    }

    /** Tailwind badge colour key (see resources design tokens). */
    public function Color(): string
    {
        return match ($this) {
            self::Placed, self::RxPending => 'amber',
            self::RxApproved, self::Packed, self::Shipped => 'blue',
            self::Delivered => 'green',
            self::RxRejected, self::Cancelled => 'red',
        };
    }

    /** Terminal states no longer advanceable by staff. */
    public function IsTerminal(): bool
    {
        return in_array($this, [self::Delivered, self::Cancelled, self::RxRejected], true);
    }
}

<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending  = 'pending';
    case Paid     = 'paid';
    case Failed   = 'failed';
    case Refunded = 'refunded';

    public function Label(): string
    {
        return ucfirst($this->value);
    }

    public function Color(): string
    {
        return match ($this) {
            self::Pending  => 'amber',
            self::Paid     => 'green',
            self::Failed   => 'red',
            self::Refunded => 'gray',
        };
    }
}

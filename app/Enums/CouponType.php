<?php

declare(strict_types=1);

namespace App\Enums;

enum CouponType: string
{
    case Percent = 'percent';
    case Fixed   = 'fixed';

    public function Label(): string
    {
        return match ($this) {
            self::Percent => 'Percentage off',
            self::Fixed   => 'Fixed amount off',
        };
    }
}

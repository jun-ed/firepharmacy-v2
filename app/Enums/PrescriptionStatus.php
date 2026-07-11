<?php

declare(strict_types=1);

namespace App\Enums;

enum PrescriptionStatus: string
{
    case Pending  = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function Label(): string
    {
        return ucfirst($this->value);
    }

    public function Color(): string
    {
        return match ($this) {
            self::Pending  => 'amber',
            self::Approved => 'green',
            self::Rejected => 'red',
        };
    }
}

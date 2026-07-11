<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Drug schedule per India's Drugs & Cosmetics Rules. Schedule X is intentionally
 * absent — it is excluded from the catalog by design (special narcotics licensing).
 */
enum DrugSchedule: string
{
    case None = 'none';   // OTC / general
    case H    = 'H';      // prescription required
    case H1   = 'H1';     // prescription required + register

    public function Label(): string
    {
        return match ($this) {
            self::None => 'OTC (no schedule)',
            self::H    => 'Schedule H',
            self::H1   => 'Schedule H1',
        };
    }

    /** Whether this schedule mandates a prescription. */
    public function RequiresPrescription(): bool
    {
        return $this !== self::None;
    }
}

<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Pharmacy;
use Illuminate\Database\Seeder;

/** The single default store. Multi-pharmacy adds more rows later. */
class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        Pharmacy::firstOrCreate(
            ['sName' => config('firepharmacy.pharmacy.name', 'FirePharmacy')],
            [
                'sGSTIN'    => config('firepharmacy.pharmacy.gstin', ''),
                'sState'    => config('firepharmacy.pharmacy.state', ''),
                'sEmail'    => config('firepharmacy.pharmacy.email', ''),
                'sPhone'    => config('firepharmacy.pharmacy.phone', ''),
                'bIsActive' => true,
            ]
        );
    }
}

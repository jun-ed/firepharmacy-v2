<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ServiceablePincode;
use Illuminate\Database\Seeder;

/** A few serviceable pincodes so checkout serviceability can be demoed. */
class PincodeSeeder extends Seeder
{
    public function run(): void
    {
        $laPincodes = [
            ['400001', 'Mumbai', 'Maharashtra', 0, 3],
            ['411001', 'Pune', 'Maharashtra', 0, 3],
            ['440001', 'Nagpur', 'Maharashtra', 49, 4],
            ['422001', 'Nashik', 'Maharashtra', 49, 4],
        ];

        foreach ($laPincodes as [$lsPincode, $lsCity, $lsState, $lnFee, $lnEta]) {
            ServiceablePincode::updateOrCreate(
                ['sPincode' => $lsPincode, 'nPharmacyID' => null],
                [
                    'sCity'          => $lsCity,
                    'sState'         => $lsState,
                    'bIsServiceable' => true,
                    'bCODAvailable'  => true,
                    'dDeliveryFee'   => $lnFee,
                    'nETADays'       => $lnEta,
                ]
            );
        }
    }
}

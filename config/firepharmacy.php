<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| FirePharmacy application settings
|--------------------------------------------------------------------------
| Store-wide defaults. Runtime-editable values (fees, thresholds) also live
| in tbl_Settings and override these where present.
*/

return [

    // Default pharmacy identity (single-store today; multi-pharmacy later).
    'pharmacy' => [
        'name'   => env('PHARMACY_NAME', 'FirePharmacy'),
        'gstin'  => env('PHARMACY_GSTIN', ''),
        'state'  => env('PHARMACY_STATE', ''),
        'email'  => env('PHARMACY_EMAIL', 'support@firepharmacy.in'),
        'phone'  => env('PHARMACY_PHONE', ''),
    ],

    // Razorpay payment gateway (rotate keys; use TEST keys locally).
    'razorpay' => [
        'key_id'         => env('RAZORPAY_KEY_ID', ''),
        'key_secret'     => env('RAZORPAY_KEY_SECRET', ''),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
        'currency'       => 'INR',
    ],

    // Order / pricing defaults (overridable via tbl_Settings).
    'orders' => [
        'default_shipping_fee'    => 49.00,
        'free_delivery_threshold' => 499.00,
        'default_gst_rate'        => 12.0,   // % — medicines commonly 5/12/18
        'order_number_prefix'     => 'FP',
    ],

    // Prescription upload rules.
    'prescriptions' => [
        'disk'           => 'prescriptions',              // private disk (see config/filesystems.php)
        'allowed_mimes'  => ['pdf', 'jpg', 'jpeg', 'png'],
        'max_size_kb'    => 8192,
    ],

    // Drug schedules we refuse to list (compliance).
    'excluded_schedules' => ['X'],
];

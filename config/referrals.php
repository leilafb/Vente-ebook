<?php

return [
    // Commission: "percent" ou "fixed"
    'type' => env('REFERRAL_COMMISSION_TYPE', 'percent'),

    // si percent: 10 = 10%
    'percent' => (float) env('REFERRAL_COMMISSION_PERCENT', 10),

    // si fixed: montant fixe
    'fixed_amount' => (float) env('REFERRAL_COMMISSION_FIXED', 2),

    'currency' => env('REFERRAL_CURRENCY', 'TND'),

    // commissions: pending puis approved après X jours (0 = approuve direct)
    'approve_after_days' => (int) env('REFERRAL_APPROVE_AFTER_DAYS', 0),

    // download token
    'download_expires_days' => (int) env('DOWNLOAD_EXPIRES_DAYS', 7),
    'download_max' => (int) env('DOWNLOAD_MAX', 3),
];
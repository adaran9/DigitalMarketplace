<?php

return [
    /*
    | Which gateway processes checkout:
    |   "test"   - built-in simulated payment page, no external account needed (default).
    |   "stripe" - Stripe Checkout. Use TEST keys only (pk_test_... / sk_test_...).
    */
    'driver' => env('PAYMENT_DRIVER', 'test'),

    'currency' => env('PAYMENT_CURRENCY', 'usd'),

    // Share of each sale credited to the author's balance (the rest is the platform commission).
    'author_share' => (float) env('AUTHOR_SHARE', 0.75),

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],
];

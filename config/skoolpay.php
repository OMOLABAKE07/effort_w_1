<?php

return [
    'url' => env('SKOOLPAY_URL', "https://live.skoolpay.ng"),
    'public_key' => env('SKOOLPAY_PUB_KEY'),
    'private_key' => env('SKOOLPAY_PRI_KEY'),
    'merchant_id' => env('SKOOLPAY_MERCHANT_ID'),
    'subscription_revenue_id' => env('SKOOLPAY_SUBSCRIPTION_REVENUE_ID')
];

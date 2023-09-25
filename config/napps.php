<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Most templating systems load templates from disk. Here you may specify
    | an array of paths that should be checked for your views. Of course
    | the usual Laravel view path has already been registered for you.
    |
    */

    'keys' => [
        'private_key' => env('NAPPS_CREDIT_PAY_PRIVATE_KEY'),
        'public_key' => env('NAPPS_CREDIT_PAY_PUBLIC_KEY'),
        'merchant_id' => env('NAPPS_CREDIT_PAY_MERCHANT_ID'),
        'revenue_id' => env('NAPPS_CREDIT_PAY_REVENUE_ID'),
        'amount' => env('NAPPS_CREDIT_PAY_AMOUNT'),
    ],



];

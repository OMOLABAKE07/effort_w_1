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
    'wema' => [
        'base_url' => env('WEMA_WALLET_BASE_URL'),
        'subscription_key' => env('WEMA_SUBSCRIPTION_KEY'),
        'x_api_key' => env('WEMA_X_API_KEY')
    ],

];

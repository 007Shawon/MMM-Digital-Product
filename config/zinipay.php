<?php

return [

    'mode' => env('ZINIPAY_MODE', 'sandbox'),

    'api_key' => env('ZINIPAY_API_KEY'),

    'endpoint' => env('ZINIPAY_LIVE_ENDPOINT') ,

    'success_url' => env('ZINIPAY_SUCCESS_URL'),
    'cancel_url'  => env('ZINIPAY_CANCEL_URL'),
    'webhook_url' => env('ZINIPAY_WEBHOOK_URL'),
];

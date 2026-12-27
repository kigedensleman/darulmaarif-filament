<?php

return [
    'smart' => [
        'url' => rtrim((string) env('SMART_API_URL', 'https://smart.darulmaarif.biz.id/api'), '/'),
        'token' => (string) env('SMART_API_TOKEN', ''),
        'portal_url' => rtrim((string) env('SMART_PORTAL_URL', 'https://smart.darulmaarif.biz.id'), '/'),
        'timeout' => (int) env('SMART_API_TIMEOUT', 6),
    ],
];

<?php


return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['http://localhost:3000'],  // React dev server এর URL
    'allowed_headers' => ['*'],
    'supports_credentials' => true,
];

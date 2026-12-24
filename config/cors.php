<?php

$rawOrigins = trim((string) env('CORS_ALLOWED_ORIGINS', '*'));
$allowedOrigins = $rawOrigins === '*'
    ? ['*']
    : array_values(array_filter(array_map('trim', explode(',', $rawOrigins))));

return [
    'paths' => ['api/*', 'private-files/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
    'allowed_origins' => $allowedOrigins,
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['Accept', 'Authorization', 'Content-Type', 'X-Requested-With', 'X-Idempotency-Key', 'Origin'],
    'exposed_headers' => [],
    'max_age' => 3600,
    'supports_credentials' => false,
];

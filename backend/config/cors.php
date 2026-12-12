<?php

return ['paths' => ['api/*', 'sanctum/csrf-cookie'], 'allowed_methods' => ['*'], 'allowed_origins' => array_filter(explode(',', (string) env('CORS_ALLOWED_ORIGINS', env('ADMIN_URL', 'http://localhost:5173')))), 'allowed_origins_patterns' => [], 'allowed_headers' => ['*'], 'exposed_headers' => ['X-Request-ID'], 'max_age' => 0, 'supports_credentials' => true];

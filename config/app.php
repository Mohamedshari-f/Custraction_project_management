<?php

return [
    'name' => 'Construction Project Management ERP',
    'version' => '1.0.0',
    'url' => env('APP_URL', 'http://localhost/constraction/public'),
    'timezone' => 'UTC',
    'locale' => 'en',
    'debug' => env('APP_DEBUG', true),
    'session_lifetime' => 7200,
    'upload_max_size' => 10485760, // 10MB
    'allowed_extensions' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'dwg'],
];

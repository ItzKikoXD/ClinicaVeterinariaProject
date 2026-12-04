<?php

use Illuminate\Support\Facades\Facade;

return [
    'name' => env('APP_NAME', 'VetCare'), 'env' => env('APP_ENV', 'production'), 'debug' => (bool) env('APP_DEBUG', false), 'url' => env('APP_URL', 'http://localhost'), 'timezone' => 'Europe/Lisbon',
    'locale' => env('APP_LOCALE', 'pt_PT'), 'fallback_locale' => env('APP_FALLBACK_LOCALE', 'pt_PT'), 'faker_locale' => env('APP_FAKER_LOCALE', 'pt_PT'),
    'cipher' => 'AES-256-CBC', 'key' => env('APP_KEY'), 'previous_keys' => array_filter(explode(',', env('APP_PREVIOUS_KEYS', ''))),
    'aliases' => Facade::defaultAliases()->toArray(),
    'maintenance' => ['driver' => env('APP_MAINTENANCE_DRIVER', 'file'), 'store' => env('APP_MAINTENANCE_STORE', 'database')],
];

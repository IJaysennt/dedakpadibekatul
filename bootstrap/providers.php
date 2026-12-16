<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isAdminRequest = preg_match('#^/admin(?:/|$)#', $requestPath) === 1;
$providers = [
    App\Providers\AppServiceProvider::class,
];

if (PHP_SAPI === 'cli' || $isAdminRequest) {
    $providers[] = App\Providers\Filament\AdminPanelProvider::class;
}

return $providers;

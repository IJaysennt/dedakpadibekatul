<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isAdminOrLivewireRequest = preg_match('#^/(admin|livewire)(?:/|-|$)#', $requestPath) === 1;
$providers = [
    App\Providers\AppServiceProvider::class,
];

if (PHP_SAPI === 'cli' || $isAdminOrLivewireRequest) {
    $providers[] = App\Providers\Filament\AdminPanelProvider::class;
}

return $providers;

<?php

namespace App\Providers;

use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('filesystems.upload_disk') === 's3' && ! env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK')) {
            config([
                'livewire.temporary_file_upload.disk' => 's3',
                'filament.default_filesystem_disk' => 's3',
            ]);
        }

        Event::listen(RequestHandled::class, function (RequestHandled $event): void {
            if ($event->request->routeIs('front.index', 'front.catalog', 'front.specs')) {
                $event->response->headers->set('X-Robots-Tag', 'index, follow');
            }
        });

        View::composer(['layouts.*', 'front.*', 'order.*'], function ($view) {
            $locale = session('locale', 'id');
            app()->setLocale($locale);
            $view->with('currentLocale', $locale);
        });
    }
}

<?php

namespace App\Providers;

use App\Support\SupabaseStorageAdapter;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;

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
        Storage::extend('supabase', function ($app, array $config) {
            $adapter = new SupabaseStorageAdapter(
                (string) ($config['url'] ?? ''),
                (string) ($config['key'] ?? ''),
                (string) ($config['bucket'] ?? 'uploads'),
            );

            return new FilesystemAdapter(
                new Filesystem($adapter, $config),
                $adapter,
                $config,
            );
        });

        if (config('filesystems.upload_disk') === 'supabase' && ! env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK')) {
            config([
                'livewire.temporary_file_upload.disk' => 'supabase',
                'filament.default_filesystem_disk' => 'supabase',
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

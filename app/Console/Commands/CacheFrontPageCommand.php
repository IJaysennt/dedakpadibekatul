<?php

namespace App\Console\Commands;

use App\Http\Controllers\FrontController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

class CacheFrontPageCommand extends Command
{
    protected $signature = 'front:cache';
    protected $description = 'Generate the static guest homepage cache';

    public function handle(): int
    {
        if (env('VERCEL') || ! is_writable(public_path())) {
            $this->info('Skipping static homepage cache on read-only filesystem.');

            return self::SUCCESS;
        }

        $appUrl = (string) config('app.url');
        URL::forceRootUrl($appUrl);
        URL::forceScheme(parse_url($appUrl, PHP_URL_SCHEME) ?: 'http');

        app()->setLocale('id');
        View::share('errors', new ViewErrorBag);

        $html = app(FrontController::class)->index()->render();
        $cssUrl = asset('css/app.css');
        $asyncCssPattern = "~<link rel=\"preload\" href=\"" . preg_quote($cssUrl, '~') . "\" as=\"style\"\s+onload=\"this\.onload=null;this\.rel='stylesheet'\">~";
        $html = preg_replace($asyncCssPattern, '<link rel="stylesheet" href="' . $cssUrl . '">', $html);

        File::put(public_path('index.html'), $html);

        $this->info('Static homepage cache generated.');

        return self::SUCCESS;
    }
}

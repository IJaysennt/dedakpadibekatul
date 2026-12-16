<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand_name',
        'web_logo',
        'hero_title',
        'hero_subtitle',
        'hero_thumbnail',
        'usd_rate',
        'delivery_area',
        'shopee_url',
        'phone',
        'email',
        'instagram',
        'address',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('front.setting');
            Artisan::call('front:cache');
        });
        static::deleted(function () {
            Cache::forget('front.setting');
            Artisan::call('front:cache');
        });
        static::restored(function () {
            Cache::forget('front.setting');
            Artisan::call('front:cache');
        });
    }
}

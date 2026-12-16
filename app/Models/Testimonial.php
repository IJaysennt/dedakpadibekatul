<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'role',
        'message',
        'rating',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('front.testimonials');
            Artisan::call('front:cache');
        });
        static::deleted(function () {
            Cache::forget('front.testimonials');
            Artisan::call('front:cache');
        });
        static::restored(function () {
            Cache::forget('front.testimonials');
            Artisan::call('front:cache');
        });
    }
}

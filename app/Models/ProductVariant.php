<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'weight_gram',
        'price',
        'stock',
        'thumbnail',
        'gallery',
        'about',
        'shopee_url',
        'is_active',
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_active' => 'boolean',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected static function booted(): void
    {
        static::saved(function (ProductVariant $variant) {
            Cache::forget('front.variants');

            if ($variant->wasChanged('thumbnail') && !empty($variant->thumbnail)) {
                Artisan::call('images:optimize');
            }

            Artisan::call('front:cache');
        });
        static::deleted(function () {
            Cache::forget('front.variants');
            Artisan::call('front:cache');
        });
        static::restored(function () {
            Cache::forget('front.variants');
            Artisan::call('front:cache');
        });
    }
}

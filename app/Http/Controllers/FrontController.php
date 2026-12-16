<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class FrontController extends Controller
{
    private function getCommonViewData($setting): array
    {
        $currency = session('currency', 'IDR');
        if (! in_array($currency, ['IDR', 'USD'])) {
            $currency = 'IDR';
        }

        $usdRate = (float) ($setting->usd_rate > 0 ? $setting->usd_rate : 16000);

        $formatPrice = function (int|float $amountIdr) use ($currency, $usdRate): string {
            if ($currency === 'USD') {
                return '$' . number_format($amountIdr / $usdRate, 2, '.', ',');
            }

            return 'Rp ' . number_format($amountIdr, 0, ',', '.');
        };

        $cart = session('cart', []);
        $cartCount = collect($cart)->sum('quantity');
        $cartTotalIdr = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return compact(
            'setting',
            'currency',
            'usdRate',
            'formatPrice',
            'cart',
            'cartCount',
            'cartTotalIdr'
        );
    }

    private function resolveSetting()
    {
        return Cache::remember('front.setting', now()->addMinutes(5), function () {
            foreach ([
                \App\Models\Setting::class,
                \App\Models\SiteSetting::class,
                \App\Models\StoreSetting::class,
                \App\Models\WebSetting::class,
            ] as $modelClass) {
                if (class_exists($modelClass)) {
                    if ($setting = $modelClass::first()) {
                        return $setting;
                    }
                }
            }

            return new \App\Models\SiteSetting([
                'brand_name' => 'Dedak Padi Bekatul',
                'hero_title' => 'Menghubungkan Komoditas Lokal dengan Peluang Pasar Global',
                'hero_subtitle' => 'Dedak padi bekatul murni hasil samping penggilingan padi berkualitas pilihan untuk peternak unggas, ikan, dan industri pakan.',
                'usd_rate' => 16000,
                'delivery_area' => 'Banjarmasin',
                'shopee_url' => 'https://shopee.co.id',
                'phone' => '083155825152',
                'email' => 'nusareach@gmail.com',
                'instagram' => 'nusareach',
                'address' => 'Barito Kuala, Kalimantan Selatan',
            ]);
        });
    }

    private function resolveVariants()
    {
        return Cache::remember('front.variants', now()->addMinutes(5), function () {
            foreach ([
                \App\Models\ProductVariant::class,
                \App\Models\Product::class,
                \App\Models\Variant::class,
            ] as $modelClass) {
                if (class_exists($modelClass)) {
                    $table = (new $modelClass)->getTable();
                    $query = $modelClass::query();

                    if (Schema::hasColumn($table, 'is_active')) {
                        $query->where('is_active', true);
                    }

                    if (Schema::hasColumn($table, 'weight_gram')) {
                        $query->orderBy('weight_gram', 'asc');
                    }

                    return $query->get();
                }
            }

            return collect();
        });
    }

    private function resolveTestimonials()
    {
        return Cache::remember('front.testimonials', now()->addMinutes(5), function () {
            if (class_exists(\App\Models\Testimonial::class)) {
                $table = (new \App\Models\Testimonial)->getTable();
                $query = \App\Models\Testimonial::query();

                if (Schema::hasColumn($table, 'is_active')) {
                    $query->where('is_active', true);
                }

                return $query->latest()->take(6)->get();
            }

            return collect();
        });
    }

    public function index()
    {
        $data = array_merge($this->getCommonViewData($this->resolveSetting()), [
            'variants'     => $this->resolveVariants(),
            'testimonials' => $this->resolveTestimonials(),
        ]);

        return view('front.index', $data);
    }

    public function catalog()
    {
        $data = array_merge($this->getCommonViewData($this->resolveSetting()), [
            'variants' => $this->resolveVariants(),
        ]);

        return view('front.catalog', $data);
    }

    public function specs()
    {
        return view('front.specs', $this->getCommonViewData($this->resolveSetting()));
    }

    public function switchCurrency(string $currency)
    {
        $currency = strtoupper($currency);

        if (! in_array($currency, ['IDR', 'USD'])) {
            abort(404);
        }

        session(['currency' => $currency]);

        return redirect()->back();
    }
}

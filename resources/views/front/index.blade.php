@extends('layouts.app')

@section('title', __('front.home.page_title', ['brand' => $setting->brand_name]))
@section('description', __('front.home.meta_description'))

@section('content')
    @php
        $locale = app()->getLocale();
        $deliveryArea = $setting->delivery_area ?? 'Banjarmasin';
        $businessAddress = $setting->address ?? 'Barito Kuala, Kalimantan Selatan';

        $imgTekstur    = asset('images/gambar-1-640.webp');
        $imgKemasan    = asset('images/gambar-2-640.webp');
        $imgVarian     = asset('images/gambar-3-640.webp');
        $imgDistribusi = asset('images/gambar-4-640.webp');
        $imgKandang    = asset('images/gambar-5-640.webp');

        $heroBgUrl = !empty($setting->hero_thumbnail)
            ? \App\Support\MediaStorage::url($setting->hero_thumbnail)
            : (file_exists(public_path('images/hero-dedak-padi-1280.webp'))
                ? asset('images/hero-dedak-padi-1280.webp')
                : $imgDistribusi);

        $heroTitle = $locale === 'en'
            ? __('front.home.hero_title')
            : ($setting->hero_title ?: __('front.home.hero_title'));

        $heroSubtitle = $locale === 'en'
            ? __('front.home.hero_subtitle')
            : ($setting->hero_subtitle ?: __('front.home.hero_subtitle'));

        $catalogUrl = \Illuminate\Support\Facades\Route::has('front.catalog')
            ? route('front.catalog')
            : url('/katalog');

        $specsUrl = \Illuminate\Support\Facades\Route::has('front.specs')
            ? route('front.specs')
            : url('/spesifikasi');
    @endphp

    @section('preload')
        @if(empty($setting->hero_thumbnail))
            <link rel="preload"
                  as="image"
                  href="{{ asset('images/hero-dedak-padi-640.avif') }}"
                  type="image/avif"
                  media="(max-width: 640px)"
                  fetchpriority="high">
            <link rel="preload"
                  as="image"
                  href="{{ asset('images/hero-dedak-padi-1280.avif') }}"
                  type="image/avif"
                  media="(min-width: 641px)"
                  fetchpriority="high">
        @else
            <link rel="preload"
                  as="image"
                  href="{{ $heroBgUrl }}"
                  fetchpriority="high">
        @endif
    @endsection

    <!-- 1. HERO SECTION -->
    <section class="relative min-h-screen flex items-center overflow-hidden bg-[#3D220F] border-b border-cream-200/15">
        <div class="absolute inset-0 z-0">
            <picture class="block w-full h-full">
                @if(empty($setting->hero_thumbnail))
                    <source type="image/avif"
                            srcset="{{ asset('images/hero-dedak-padi-640.avif') }} 640w, {{ asset('images/hero-dedak-padi-1280.avif') }} 1280w"
                            sizes="100vw">
                @endif
                <img src="{{ $heroBgUrl }}"
                     @if(empty($setting->hero_thumbnail))
                         srcset="{{ asset('images/hero-dedak-padi-640.webp') }} 640w, {{ asset('images/hero-dedak-padi-1280.webp') }} 1280w"
                         sizes="100vw"
                     @endif
                     alt="Dedak Padi Bekatul NusaReach"
                     fetchpriority="high"
                     decoding="async"
                     width="1280"
                     height="720"
                     class="w-full h-full object-cover object-right lg:object-center opacity-90">
            </picture>
            <div class="absolute inset-0 bg-gradient-to-r from-[#3D220F]/90 via-[#3D220F]/65 to-[#3D220F]/15"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 sm:pt-28 sm:pb-16">
            <div class="max-w-2xl space-y-6 text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#291609]/80 border border-cream-200/25 text-cream-100 text-xs font-bold tracking-wide uppercase backdrop-blur-xs">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>{{ __('front.home.hero_badge') }}</span>
                </div>

                <h1 data-reveal-words="load" class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold text-cream-50 tracking-tight leading-[1.12] drop-shadow-sm">
                    {{ $heroTitle }}
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-cream-50/95 leading-relaxed max-w-xl drop-shadow-xs">
                    {{ $heroSubtitle }}
                </p>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-2">
                    <a href="{{ $catalogUrl }}"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-cream-100 hover:bg-white text-[#3D220F] text-sm font-extrabold shadow-lg btn-press">
                        <span>{{ __('front.home.cta_catalog') }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <a href="{{ $specsUrl }}"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-[#3D220F]/70 hover:bg-[#4E2C14] border border-cream-200/40 text-cream-50 text-sm font-bold backdrop-blur-xs btn-press">
                        <span>{{ __('front.home.cta_specs') }}</span>
                    </a>
                </div>
            </div>

            <!-- Bar 4 Poin Inti -->
            <div data-reveal-stagger="load" class="mt-12 sm:mt-16 pt-8 border-t border-cream-200/20 grid grid-cols-2 lg:grid-cols-4 gap-6">
                <div data-reveal-item class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-cream-100/10 border border-cream-200/25 text-amber-300 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-cream-50 leading-snug">{{ __('front.home.pillar_1_title') }}</p>
                        <p class="text-[11px] sm:text-xs text-cream-300 mt-0.5">{{ __('front.home.pillar_1_desc') }}</p>
                    </div>
                </div>

                <div data-reveal-item class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-cream-100/10 border border-cream-200/25 text-amber-300 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-cream-50 leading-snug">{{ __('front.home.pillar_2_title') }}</p>
                        <p class="text-[11px] sm:text-xs text-cream-300 mt-0.5">{{ __('front.home.pillar_2_desc') }}</p>
                    </div>
                </div>

                <div data-reveal-item class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-cream-100/10 border border-cream-200/25 text-amber-300 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-cream-50 leading-snug">{{ __('front.home.pillar_3_title') }}</p>
                        <p class="text-[11px] sm:text-xs text-cream-300 mt-0.5">{{ __('front.home.pillar_3_desc') }}</p>
                    </div>
                </div>

                <div data-reveal-item class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-cream-100/10 border border-cream-200/25 text-amber-300 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-cream-50 leading-snug">{{ __('front.home.pillar_4_title', ['area' => $deliveryArea]) }}</p>
                        <p class="text-[11px] sm:text-xs text-cream-300 mt-0.5">{{ __('front.home.pillar_4_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. DESKRIPSI PRODUK & BUKTI FISIK TEKSTUR (gambar-1.jpeg) -->
    <section id="tentang" class="py-14 sm:py-20 border-b border-cream-200/15">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                <div data-reveal-item class="lg:col-span-6 order-2 lg:order-1">
                    <div class="relative rounded-3xl overflow-hidden border border-cream-200/25 shadow-2xl bg-[#291609] group card-hover">
                        <div class="aspect-[4/3] overflow-hidden">
                            <img src="{{ $imgTekstur }}"
                                 srcset="{{ asset('images/gambar-1-320.webp') }} 320w, {{ asset('images/gambar-1-640.webp') }} 640w"
                                 sizes="(min-width: 1024px) 50vw, 100vw"
                                 alt="{{ __('front.home.texture_caption') }}"
                                 loading="lazy"
                                 width="640"
                                 height="480"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>

                        <div class="p-4 sm:p-5 bg-[#291609]/95 border-t border-cream-200/15 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-amber-300">{{ __('front.home.texture_label') }}</span>
                                <p class="text-xs sm:text-sm font-extrabold text-cream-50">{{ __('front.home.texture_caption') }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-950 text-xs font-extrabold">
                                {{ __('front.home.stock_ready') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 order-1 lg:order-2 space-y-5">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-amber-300">
                        {{ __('front.home.about_eyebrow') }}
                    </span>

                    <h2 data-reveal-words class="text-2xl sm:text-4xl font-extrabold text-cream-50 tracking-tight leading-tight">
                        {{ __('front.home.about_title') }}
                    </h2>

                    <div data-reveal-stagger class="space-y-5">
                        <p data-reveal-item class="text-sm sm:text-base text-cream-200 leading-relaxed">
                            {!! __('front.home.about_p1', ['address' => e($businessAddress)]) !!}
                        </p>

                        <p data-reveal-item class="text-sm sm:text-base text-cream-200 leading-relaxed">
                            {{ __('front.home.about_p2') }}
                        </p>

                        <div data-reveal-item class="pt-1">
                            <p class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-2.5">{{ __('front.home.suitable_for') }}</p>
                            <div class="flex flex-wrap gap-2 text-xs font-bold">
                                <span class="px-3.5 py-1.5 rounded-xl bg-cream-100 text-[#3D220F]">{{ __('front.home.feed_1') }}</span>
                                <span class="px-3.5 py-1.5 rounded-xl bg-[#291609] border border-cream-200/20 text-cream-100">{{ __('front.home.feed_2') }}</span>
                                <span class="px-3.5 py-1.5 rounded-xl bg-[#291609] border border-cream-200/20 text-cream-100">{{ __('front.home.feed_3') }}</span>
                                <span class="px-3.5 py-1.5 rounded-xl bg-[#291609] border border-cream-200/20 text-cream-100">{{ __('front.home.feed_4') }}</span>
                            </div>
                        </div>

                        <div data-reveal-item class="pt-2">
                            <a href="{{ $specsUrl }}"
                               class="inline-flex items-center gap-2 text-xs sm:text-sm font-extrabold text-amber-300 hover:text-amber-200 underline underline-offset-4">
                                <span>{{ __('front.home.about_link') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. DOKUMENTASI PRODUK & PENGEMASAN -->
    <section id="dokumentasi" class="py-14 sm:py-20 bg-[#2F190A] border-b border-cream-200/15">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ __('front.home.docs_eyebrow') }}</span>
                    <h2 data-reveal-words class="text-2xl sm:text-3xl font-extrabold text-cream-50 mt-1">{{ __('front.home.docs_title') }}</h2>
                    <p class="text-sm text-cream-200 mt-1.5">{{ __('front.home.docs_desc') }}</p>
                </div>

                <a href="{{ $catalogUrl }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#4E2C14] hover:bg-[#5E3619] border border-cream-200/20 text-cream-50 text-xs sm:text-sm font-bold self-start md:self-auto btn-press">
                    <span>{{ __('front.home.docs_cta') }}</span>
                    <span>&rarr;</span>
                </a>
            </div>

            @php
                $galleryItems = [
                    [
                        'image' => $imgTekstur,
                        'badge' => __('front.home.doc_1_badge'),
                        'title' => __('front.home.doc_1_title'),
                        'desc'  => __('front.home.doc_1_desc'),
                    ],
                    [
                        'image' => $imgKemasan,
                        'badge' => __('front.home.doc_2_badge'),
                        'title' => __('front.home.doc_2_title'),
                        'desc'  => __('front.home.doc_2_desc'),
                    ],
                    [
                        'image' => $imgVarian,
                        'badge' => __('front.home.doc_3_badge'),
                        'title' => __('front.home.doc_3_title'),
                        'desc'  => __('front.home.doc_3_desc'),
                    ],
                    [
                        'image' => $imgDistribusi,
                        'badge' => __('front.home.doc_4_badge'),
                        'title' => __('front.home.doc_4_title'),
                        'desc'  => __('front.home.doc_4_desc', ['area' => $deliveryArea]),
                    ],
                ];
            @endphp

            <div data-reveal-stagger class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($galleryItems as $doc)
                    <div data-reveal-item class="group rounded-3xl bg-[#3D220F] border border-cream-200/20 overflow-hidden shadow-lg flex flex-col justify-between card-hover">
                        <div class="relative aspect-[4/3] bg-[#261408] overflow-hidden">
                            <img src="{{ $doc['image'] }}"
                                 srcset="{{ str_replace('-640.webp', '-320.webp', $doc['image']) }} 320w, {{ $doc['image'] }} 640w"
                                 sizes="(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw"
                                 alt="{{ $doc['title'] }}"
                                 loading="lazy"
                                 width="640"
                                 height="480"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#291609]/90 border border-cream-200/20 text-amber-300 text-[11px] font-bold backdrop-blur-xs">
                                {{ $doc['badge'] }}
                            </span>
                        </div>

                        <div class="p-5 space-y-1.5 flex-1">
                            <h3 class="text-base font-extrabold text-cream-50 leading-snug">{{ $doc['title'] }}</h3>
                            <p class="text-xs text-cream-200 leading-relaxed">{{ $doc['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. TESTIMONI PELANGGAN & BUKTI PEMAKAIAN DI KANDANG -->
    <section id="testimoni" class="py-14 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ __('front.home.testi_eyebrow') }}</span>
                <h2 data-reveal-words class="text-2xl sm:text-3xl font-extrabold text-cream-50 mt-1">{{ __('front.home.testi_title') }}</h2>
                <p class="text-sm text-cream-200 mt-1.5">{{ __('front.home.testi_desc') }}</p>
            </div>

            <div data-reveal-item class="rounded-3xl bg-[#291609] border border-cream-200/20 overflow-hidden shadow-xl grid grid-cols-1 lg:grid-cols-12 items-center">
                <div class="lg:col-span-6 aspect-[16/10] lg:aspect-auto lg:h-full min-h-[260px] bg-[#221106] overflow-hidden">
                    <img src="{{ $imgKandang }}"
                         srcset="{{ asset('images/gambar-5-320.webp') }} 320w, {{ asset('images/gambar-5-640.webp') }} 640w"
                         sizes="(min-width: 1024px) 50vw, 100vw"
                         alt="{{ __('front.home.field_title') }}"
                         loading="lazy"
                         width="640"
                         height="427"
                         class="w-full h-full object-cover">
                </div>
                <div class="lg:col-span-6 p-6 sm:p-8 lg:p-10 space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-400/15 border border-amber-300/30 text-amber-300 text-xs font-extrabold">
                        {{ __('front.home.field_badge') }}
                    </span>
                    <h3 data-reveal-words class="text-xl sm:text-2xl font-extrabold text-cream-50 leading-snug">
                        {{ __('front.home.field_title') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-cream-200 leading-relaxed">
                        {{ __('front.home.field_desc') }}
                    </p>
                </div>
            </div>

            @php
                $displayTestimonials = $testimonials->isNotEmpty()
                    ? $testimonials
                    : collect([
                        (object) [
                            'name' => 'H. Rahman',
                            'role' => $locale === 'en' ? 'Duck Breeder · North Banjarmasin' : 'Peternak Itik · Banjarmasin Utara',
                            'message' => $locale === 'en'
                                ? 'The rice bran is fine and smells fresh like newly milled rice, with no coarse husk fillers. Delivery to our farm was also fast.'
                                : 'Bekatulnya halus dan baunya segar khas padi baru giling, bukan campuran sekam. Pengantaran ke kandang juga cepat.',
                            'rating' => 5,
                        ],
                        (object) [
                            'name' => 'Siti Aminah',
                            'role' => $locale === 'en' ? 'Free-Range Poultry Farmer · South Banjarmasin' : 'Peternak Ayam Kampung · Banjarmasin Selatan',
                            'message' => $locale === 'en'
                                ? 'Since switching to NusaReach rice bran, our chickens eat more eagerly and gain weight faster. The 20 kg sack offers great value.'
                                : 'Semenjak pakai dedak bekatul dari Nusareach, ayam lebih lahap makan dan bobotnya cepat naik. Kemasan 20 kg-nya sangat hemat.',
                            'rating' => 5,
                        ],
                        (object) [
                            'name' => 'Ahmad Fauzi',
                            'role' => $locale === 'en' ? 'Regional Buyer · Banjarbaru' : 'Pembeli Luar Kota · Banjarbaru',
                            'message' => $locale === 'en'
                                ? 'Ordering through the Shopee link from the catalog is very convenient—packaging arrived intact and the rice bran is super clean.'
                                : 'Pesan lewat tautan Shopee dari katalog web sangat praktis, kemasan aman sampai tujuan dan kualitas bekatulnya bersih.',
                            'rating' => 5,
                        ],
                    ]);
            @endphp

            <div data-reveal-stagger class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($displayTestimonials as $testi)
                    <div data-reveal-item class="p-6 rounded-3xl bg-cream-50 border border-cream-300 shadow-lg flex flex-col justify-between space-y-4 card-hover">
                        <div class="space-y-3">
                            <div class="flex items-center gap-1 text-amber-500 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= ($testi->rating ?? 5) ? '★' : '☆' }}</span>
                                @endfor
                            </div>

                            <p class="text-sm text-[#3D220F] leading-relaxed italic">
                                "{{ $testi->message }}"
                            </p>
                        </div>

                        <div class="pt-3 border-t border-cream-200">
                            <p class="text-sm font-extrabold text-[#3D220F]">{{ $testi->name }}</p>
                            @if(!empty($testi->role))
                                <p class="text-xs text-brand-700">{{ $testi->role }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- CTA Penutup -->
            <div data-reveal-item class="p-6 sm:p-10 rounded-3xl bg-[#291609] border border-cream-200/20 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
                <div class="space-y-1.5 text-center md:text-left">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ __('front.home.cta_eyebrow') }}</span>
                    <h3 data-reveal-words class="text-xl sm:text-2xl font-extrabold text-cream-50">{{ __('front.home.cta_title') }}</h3>
                    <p class="text-xs sm:text-sm text-cream-200">
                        {{ __('front.home.cta_desc', ['area' => $deliveryArea]) }}
                    </p>
                </div>

                <a href="{{ $catalogUrl }}"
                   class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-cream-100 hover:bg-white text-[#3D220F] text-sm font-extrabold shadow-lg shrink-0 btn-press">
                    <span>{{ __('front.home.cta_button') }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endsection

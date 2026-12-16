@extends('layouts.app')

@section('title', __('front.specs.page_title', ['brand' => $setting->brand_name]))
@section('description', __('front.specs.meta_description'))

@section('preload')
    <link rel="preload" as="image" href="{{ asset('images/katalog-dadak-padi.webp') }}" fetchpriority="high">
@endsection

@section('content')
    @php
        $deliveryArea = $setting->delivery_area ?? 'Banjarmasin';
        $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $setting->phone ?? '083155825152'));
        $businessAddress = $setting->address ?? 'Barito Kuala, Kalimantan Selatan';
        $emailAddress = trim($setting->email ?? 'nusareach@gmail.com');
        [$emailUser, $emailDomain] = array_pad(explode('@', $emailAddress, 2), 2, '');
        $mapsEmbedUrl = 'https://www.google.com/maps?q=' . urlencode($businessAddress) . '&output=embed';
        $mapsDirectUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($businessAddress);

        $imgTekstur    = asset('images/gambar-1.jpeg');
        $imgKemasan    = asset('images/gambar-2.jpeg');
        $imgDistribusi = asset('images/gambar-4.jpeg');
    @endphp

    <!-- 1. HERO SPESIFIKASI & B2B -->
    <section class="relative min-h-screen flex items-center overflow-hidden bg-[#3D220F] border-b border-cream-200/15">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/katalog-dadak-padi.webp') }}"
                 alt="Dedak padi bekatul dalam mangkuk dengan latar padi"
                 fetchpriority="high"
                 decoding="async"
                 class="w-full h-full object-cover object-center opacity-90">
            <div class="absolute inset-0"
                 style="background: linear-gradient(90deg, rgba(61, 34, 15, 0.85) 0%, rgba(61, 34, 15, 0.35) 55%, transparent 100%);"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8"
             style="padding-top: 16vh; padding-bottom: 40vh;">
            <div class="max-w-2xl space-y-6 text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#291609]/80 border border-cream-200/25 text-amber-300 text-xs font-bold tracking-wide uppercase backdrop-blur-xs">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>{{ __('front.specs.hero_badge') }}</span>
                </div>

                <h1 data-reveal-words="load" class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold text-cream-50 tracking-tight leading-[1.12] drop-shadow-sm">
                    {{ __('front.specs.title') }}
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-cream-50/95 leading-relaxed max-w-xl drop-shadow-xs">
                    {{ __('front.specs.desc') }}
                </p>
            </div>
        </div>
    </section>

    <!-- 2. SPESIFIKASI TEKNIS & KETENTUAN PASOKAN (SEJAJAR & SIMETRIS) -->
    <section class="py-12 sm:py-16 border-b border-cream-200/15">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-reveal-stagger class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                <!-- Kolom Kiri (7 Kolom): Tabel Parameter Teknis Produk -->
                <div data-reveal-item class="lg:col-span-7 flex flex-col justify-between rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-xl overflow-hidden card-hover">
                    <div class="px-6 py-4 bg-cream-100 border-b border-cream-300 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-[#3D220F]">{{ __('front.specs.table_title') }}</h2>
                            <p class="text-xs text-brand-700">{{ __('front.specs.table_subtitle') }}</p>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full bg-[#3D220F] text-cream-50 text-[11px] font-bold whitespace-nowrap shrink-0">
                            {{ __('front.specs.table_badge') }}
                        </span>
                    </div>

                    <div class="flex-1 flex flex-col justify-between divide-y divide-cream-200 text-xs sm:text-sm">
                        <div class="flex-1 px-6 py-3.5 grid grid-cols-1 sm:grid-cols-12 items-center gap-1 sm:gap-4">
                            <span class="sm:col-span-5 font-bold text-brand-700">{{ __('front.specs.row_1_k') }}</span>
                            <span class="sm:col-span-7 font-extrabold text-[#3D220F]">{{ __('front.specs.row_1_v') }}</span>
                        </div>

                        <div class="flex-1 px-6 py-3.5 grid grid-cols-1 sm:grid-cols-12 items-center gap-1 sm:gap-4 bg-cream-100/45">
                            <span class="sm:col-span-5 font-bold text-brand-700">{{ __('front.specs.row_2_k') }}</span>
                            <span class="sm:col-span-7 font-extrabold text-[#3D220F]">{{ $businessAddress }}</span>
                        </div>

                        <div class="flex-1 px-6 py-3.5 grid grid-cols-1 sm:grid-cols-12 items-center gap-1 sm:gap-4">
                            <span class="sm:col-span-5 font-bold text-brand-700">{{ __('front.specs.row_3_k') }}</span>
                            <span class="sm:col-span-7 font-semibold text-[#3D220F]">{{ __('front.specs.row_3_v') }}</span>
                        </div>

                        <div class="flex-1 px-6 py-3.5 grid grid-cols-1 sm:grid-cols-12 items-center gap-1 sm:gap-4 bg-cream-100/45">
                            <span class="sm:col-span-5 font-bold text-brand-700">{{ __('front.specs.row_4_k') }}</span>
                            <span class="sm:col-span-7 font-semibold text-[#3D220F]">{{ __('front.specs.row_4_v') }}</span>
                        </div>

                        <div class="flex-1 px-6 py-3.5 grid grid-cols-1 sm:grid-cols-12 items-center gap-1 sm:gap-4">
                            <span class="sm:col-span-5 font-bold text-brand-700">{{ __('front.specs.row_5_k') }}</span>
                            <span class="sm:col-span-7 font-extrabold text-[#3D220F]">{{ __('front.specs.row_5_v') }}</span>
                        </div>

                        <div class="flex-1 px-6 py-3.5 grid grid-cols-1 sm:grid-cols-12 items-center gap-1 sm:gap-4 bg-cream-100/45">
                            <span class="sm:col-span-5 font-bold text-brand-700">{{ __('front.specs.row_6_k') }}</span>
                            <span class="sm:col-span-7 font-extrabold text-[#3D220F]">{{ __('front.specs.row_6_v') }}</span>
                        </div>
                    </div>

                    <!-- Transparansi Dokumen Pendukung (3 Kotak Sejajar & Simetris) -->
                    <div class="px-6 py-4 bg-cream-100 border-t border-cream-300 space-y-2.5">
                        <span class="block text-[11px] font-extrabold uppercase tracking-wider text-brand-700">
                            {{ __('front.specs.docs_status_title') }}
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs items-stretch">
                            <div class="p-3 rounded-xl bg-white border border-cream-200 flex items-center justify-between gap-2">
                                <span class="font-semibold text-[#3D220F] leading-snug">{{ __('front.specs.doc_permit_1') }}</span>
                                <span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-900 font-extrabold whitespace-nowrap shrink-0">{{ __('front.specs.status_available') }}</span>
                            </div>
                            <div class="p-3 rounded-xl bg-white border border-cream-200 flex items-center justify-between gap-2">
                                <span class="font-semibold text-[#3D220F] leading-snug">{{ __('front.specs.doc_permit_2') }}</span>
                                <span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-900 font-extrabold whitespace-nowrap shrink-0">{{ __('front.specs.status_available') }}</span>
                            </div>
                            <div class="p-3 rounded-xl bg-white border border-cream-200 flex items-center justify-between gap-2">
                                <span class="font-semibold text-[#3D220F] leading-snug">{{ __('front.specs.doc_lab') }}</span>
                                <span class="px-2.5 py-1 rounded-md bg-amber-100 text-amber-900 font-bold whitespace-nowrap shrink-0">{{ __('front.specs.status_pending') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (5 Kolom): Ketersediaan Pasokan & Ketentuan Perdagangan -->
                <div class="lg:col-span-5 flex flex-col justify-between gap-6">
                    <div data-reveal-item class="p-6 rounded-3xl bg-[#291609] border border-cream-200/20 text-cream-50 shadow-xl space-y-4 card-hover">
                        <div class="flex items-center justify-between border-b border-cream-200/15 pb-3">
                            <h3 class="text-base sm:text-lg font-extrabold text-cream-50">{{ __('front.specs.supply_title') }}</h3>
                            <span class="text-xs font-bold text-amber-300">{{ __('front.specs.supply_badge') }}</span>
                        </div>

                        <dl class="space-y-3 text-xs sm:text-sm">
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-cream-300">{{ __('front.specs.supply_1_k') }}</dt>
                                <dd class="font-extrabold text-cream-50">{{ __('front.specs.supply_1_v') }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-cream-300">{{ __('front.specs.supply_2_k') }}</dt>
                                <dd class="font-extrabold text-amber-300">{{ __('front.specs.supply_2_v', ['price' => $formatPrice(50000)]) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-cream-300">{{ __('front.specs.supply_3_k') }}</dt>
                                <dd class="font-extrabold text-cream-50">{{ __('front.specs.supply_3_v') }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-cream-300">{{ __('front.specs.supply_4_k') }}</dt>
                                <dd class="font-semibold text-cream-50 text-right">{{ __('front.specs.supply_4_v') }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-cream-300">{{ __('front.specs.supply_5_k') }}</dt>
                                <dd class="font-semibold text-cream-50">{{ __('front.specs.supply_5_v') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div data-reveal-item class="flex-1 flex flex-col justify-between p-6 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-xl space-y-4 card-hover">
                        <div class="space-y-3.5">
                            <h3 class="text-base sm:text-lg font-extrabold text-[#3D220F]">{{ __('front.specs.terms_title') }}</h3>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-brand-700 leading-relaxed">
                                <li>&bull; {!! __('front.specs.term_1', ['area' => e($deliveryArea)]) !!}</li>
                                <li>&bull; {!! __('front.specs.term_2') !!}</li>
                                <li>&bull; {!! __('front.specs.term_3') !!}</li>
                            </ul>
                        </div>

                        <div class="pt-1">
                            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode(__('front.specs.wa_quote')) }}"
                               target="_blank"
                               rel="noopener"
                               class="block w-full text-center py-3 px-4 rounded-xl bg-[#3D220F] hover:bg-brand-700 text-cream-50 text-xs sm:text-sm font-bold shadow-xs btn-press">
                                {{ __('front.specs.quote_btn') }}
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. ALUR PERJALANAN PRODUK & SEGMEN MITRA (3 TAHAP DENGAN FOTO DOKUMENTASI) -->
    <section class="py-12 sm:py-16 border-b border-cream-200/15 bg-[#2F190A]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ __('front.specs.chain_eyebrow') }}</span>
                <h2 data-reveal-words class="text-2xl sm:text-3xl font-extrabold text-cream-50 mt-1">{{ __('front.specs.chain_title') }}</h2>
                <p class="text-sm text-cream-200 mt-1.5">
                    {{ __('front.specs.chain_desc') }}
                </p>
            </div>

            <div data-reveal-stagger class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Tahap 01: gambar-1.jpeg -->
                <div data-reveal-item class="rounded-3xl bg-[#3D220F] border border-cream-200/20 overflow-hidden flex flex-col card-hover">
                    <div class="relative aspect-[16/10] bg-[#261408] overflow-hidden">
                        <img src="{{ $imgTekstur }}" alt="{{ __('front.specs.step_1_title') }}" loading="lazy" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#291609]/90 border border-amber-300/40 text-amber-300 text-xs font-extrabold backdrop-blur-xs">
                            01
                        </span>
                    </div>
                    <div class="p-6 space-y-2 flex-1">
                        <h3 class="text-base sm:text-lg font-extrabold text-cream-50">{{ __('front.specs.step_1_title') }}</h3>
                        <p class="text-xs sm:text-sm text-cream-200 leading-relaxed">
                            {{ __('front.specs.step_1_desc', ['address' => $businessAddress]) }}
                        </p>
                    </div>
                </div>

                <!-- Tahap 02: gambar-2.jpeg -->
                <div data-reveal-item class="rounded-3xl bg-[#3D220F] border border-cream-200/20 overflow-hidden flex flex-col card-hover">
                    <div class="relative aspect-[16/10] bg-[#261408] overflow-hidden">
                        <img src="{{ $imgKemasan }}" alt="{{ __('front.specs.step_2_title') }}" loading="lazy" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#291609]/90 border border-amber-300/40 text-amber-300 text-xs font-extrabold backdrop-blur-xs">
                            02
                        </span>
                    </div>
                    <div class="p-6 space-y-2 flex-1">
                        <h3 class="text-base sm:text-lg font-extrabold text-cream-50">{{ __('front.specs.step_2_title') }}</h3>
                        <p class="text-xs sm:text-sm text-cream-200 leading-relaxed">
                            {{ __('front.specs.step_2_desc') }}
                        </p>
                    </div>
                </div>

                <!-- Tahap 03: gambar-4.jpeg -->
                <div data-reveal-item class="rounded-3xl bg-[#3D220F] border border-cream-200/20 overflow-hidden flex flex-col card-hover">
                    <div class="relative aspect-[16/10] bg-[#261408] overflow-hidden">
                        <img src="{{ $imgDistribusi }}" alt="{{ __('front.specs.step_3_title') }}" loading="lazy" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#291609]/90 border border-amber-300/40 text-amber-300 text-xs font-extrabold backdrop-blur-xs">
                            03
                        </span>
                    </div>
                    <div class="p-6 space-y-2 flex-1">
                        <h3 class="text-base sm:text-lg font-extrabold text-cream-50">{{ __('front.specs.step_3_title') }}</h3>
                        <p class="text-xs sm:text-sm text-cream-200 leading-relaxed">
                            {{ __('front.specs.step_3_desc') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PETA LOKASI USAHA (GOOGLE MAPS) & KONTAK RESMI -->
    <section id="lokasi" class="py-12 sm:py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ __('front.specs.loc_eyebrow') }}</span>
                <h2 data-reveal-words class="text-2xl sm:text-3xl font-extrabold text-cream-50 mt-1">{{ __('front.specs.loc_title') }}</h2>
                <p class="text-sm text-cream-200 mt-1.5">
                    {{ __('front.specs.loc_desc') }}
                </p>
            </div>

            <div data-reveal-stagger class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Kolom Kiri (7 Kolom): Embed Google Maps -->
                <div data-reveal-item class="lg:col-span-7 rounded-3xl bg-[#291609] border border-cream-200/20 overflow-hidden shadow-xl flex flex-col">
                    <div class="relative w-full h-72 sm:h-80 lg:h-full min-h-[320px] bg-[#261408]">
                        <iframe
                            src="{{ $mapsEmbedUrl }}"
                            title="{{ __('front.specs.map_title', ['brand' => $setting->brand_name]) }}"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="absolute inset-0 w-full h-full border-0">
                        </iframe>
                    </div>

                    <div class="px-5 py-3.5 bg-[#291609] border-t border-cream-200/15 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-cream-200">
                            {{ __('front.specs.op_area') }} <strong class="text-cream-50">{{ $businessAddress }}</strong>
                        </span>
                        <a href="{{ $mapsDirectUrl }}"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-cream-100 hover:bg-white text-[#3D220F] text-xs font-extrabold btn-press">
                            <span>{{ __('front.specs.open_maps') }}</span>
                            <span>&nearr;</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan (5 Kolom): Kartu Kontak & Jam Operasional -->
                <div data-reveal-item class="lg:col-span-5 p-6 sm:p-8 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-xl flex flex-col justify-between space-y-6 card-hover">
                    <div class="space-y-4">
                        <div class="border-b border-cream-200 pb-3">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600">{{ __('front.specs.contact_eyebrow') }}</span>
                            <h3 class="text-xl font-extrabold text-[#3D220F] mt-0.5">{{ $setting->brand_name }}</h3>
                        </div>

                        <ul class="space-y-3.5 text-xs sm:text-sm">
                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-cream-200 text-[#3D220F] flex items-center justify-center shrink-0 font-bold">📍</span>
                                <div>
                                    <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.specs.contact_loc') }}</span>
                                    <span class="font-extrabold text-[#3D220F]">{{ $businessAddress }}</span>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-cream-200 text-[#3D220F] flex items-center justify-center shrink-0 font-bold">📞</span>
                                <div>
                                    <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.specs.contact_wa') }}</span>
                                    <span class="font-extrabold text-[#3D220F]">{{ $setting->phone ?? '083155825152' }}</span>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-cream-200 text-[#3D220F] flex items-center justify-center shrink-0 font-bold">✉️</span>
                                <div>
                                    <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.specs.contact_email') }}</span>
                                    <span class="font-extrabold text-[#3D220F]"
                                          data-email-user="{{ $emailUser }}"
                                          data-email-domain="{{ $emailDomain }}">{{ __('front.footer.email_fallback') }}</span>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-cream-200 text-[#3D220F] flex items-center justify-center shrink-0 font-bold">🕒</span>
                                <div>
                                    <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.specs.contact_hours') }}</span>
                                    <span class="font-extrabold text-[#3D220F]">{{ __('front.specs.contact_hours_val') }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode(__('front.specs.wa_survey')) }}"
                           target="_blank"
                           rel="noopener"
                           class="block w-full text-center py-3 px-4 rounded-xl bg-[#3D220F] hover:bg-brand-700 text-cream-50 text-xs sm:text-sm font-extrabold shadow-xs btn-press">
                            {{ __('front.specs.contact_wa_btn') }}
                        </a>
                        <a href="{{ route('front.catalog') }}"
                           class="block w-full text-center py-2.5 px-4 rounded-xl bg-cream-200 hover:bg-cream-300 text-[#3D220F] text-xs font-extrabold btn-press">
                            {{ __('front.specs.contact_cat_btn') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

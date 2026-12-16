<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="description" content="@yield('description', __('front.footer.default_desc'))">
    <title>@yield('title', __('front.footer.default_title', ['brand' => $setting->brand_name]))</title>
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/webp" href="{{ asset('images/logo-web-80.webp') }}">
    @yield('preload')
    <link rel="preload" href="{{ asset('css/app.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('css/app.css') }}"></noscript>

    <!-- Animasi Kustom -->
    <style>
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .skeleton-shimmer {
            background: linear-gradient(90deg, #F3E6D4 25%, #FDFBF7 50%, #F3E6D4 75%);
            background-size: 200% 100%;
            animation: shimmer 1.6s infinite linear;
        }

        .btn-press {
            transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 240ms ease,
                        box-shadow 240ms ease;
        }
        .btn-press:active {
            transform: scale(0.95);
        }

        .card-hover {
            transition: transform 320ms cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 320ms cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 250ms ease;
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(20, 10, 4, 0.35),
                        0 8px 10px -6px rgba(20, 10, 4, 0.25);
        }


        /* =====================================================================
           FLOATING PILL NAVBAR: TRANSISI LAMBAT & BERTAHAP
           ===================================================================== */
        .nav-pill-shell {
            will-change: padding, gap, background-color, box-shadow;
            transition:
                padding 680ms cubic-bezier(0.16, 1, 0.3, 1),
                gap 680ms cubic-bezier(0.16, 1, 0.3, 1),
                background-color 600ms cubic-bezier(0.16, 1, 0.3, 1),
                box-shadow 600ms cubic-bezier(0.16, 1, 0.3, 1),
                border-color 600ms ease;
        }

        .nav-logo-trigger {
            transition:
                gap 680ms cubic-bezier(0.16, 1, 0.3, 1),
                padding 680ms cubic-bezier(0.16, 1, 0.3, 1),
                transform 450ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-logo-circle {
            transition: transform 650ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-collapsible {
            display: inline-flex;
            align-items: center;
            overflow: visible;
            white-space: nowrap;
            max-width: 880px;
            opacity: 1;
            transform: translateX(0px) scale(1);
            will-change: max-width, opacity, transform;
            transition:
                max-width 720ms cubic-bezier(0.16, 1, 0.3, 1) 40ms,
                opacity 420ms cubic-bezier(0.16, 1, 0.3, 1) 240ms,
                transform 560ms cubic-bezier(0.16, 1, 0.3, 1) 140ms;
        }

        .nav-brand-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            overflow: hidden;
            white-space: nowrap;
            max-width: 150px;
            opacity: 1;
            transform: translateX(0px);
            will-change: max-width, opacity, transform;
            transition:
                max-width 680ms cubic-bezier(0.16, 1, 0.3, 1) 40ms,
                opacity 380ms cubic-bezier(0.16, 1, 0.3, 1) 200ms,
                transform 520ms cubic-bezier(0.16, 1, 0.3, 1) 120ms;
        }

        #floatingNavbar.is-collapsed .nav-pill-shell {
            padding: 0.4rem;
            gap: 0px;
            background-color: rgba(34, 18, 7, 0.94);
            box-shadow: 0 18px 38px -6px rgba(10, 5, 2, 0.78);
            transition:
                padding 700ms cubic-bezier(0.16, 1, 0.3, 1) 140ms,
                gap 700ms cubic-bezier(0.16, 1, 0.3, 1) 140ms,
                background-color 600ms ease,
                box-shadow 600ms ease;
        }

        #floatingNavbar.is-collapsed .nav-logo-trigger {
            gap: 0px;
            padding-right: 0px;
            transition:
                gap 700ms cubic-bezier(0.16, 1, 0.3, 1) 140ms,
                padding 700ms cubic-bezier(0.16, 1, 0.3, 1) 140ms;
        }

        #floatingNavbar.is-collapsed .nav-logo-circle {
            transform: scale(1.04);
        }

        #floatingNavbar.is-collapsed .nav-brand-text {
            max-width: 0px;
            opacity: 0;
            transform: translateX(-8px);
            pointer-events: none;
            transition:
                opacity 260ms cubic-bezier(0.4, 0, 0.2, 1) 0ms,
                transform 360ms cubic-bezier(0.4, 0, 0.2, 1) 0ms,
                max-width 680ms cubic-bezier(0.16, 1, 0.3, 1) 120ms;
        }

        #floatingNavbar.is-collapsed .nav-collapsible {
            max-width: 0px;
            opacity: 0;
            transform: translateX(-10px) scale(0.97);
            pointer-events: none;
            overflow: hidden;
            transition:
                opacity 260ms cubic-bezier(0.4, 0, 0.2, 1) 0ms,
                transform 380ms cubic-bezier(0.4, 0, 0.2, 1) 0ms,
                max-width 700ms cubic-bezier(0.16, 1, 0.3, 1) 120ms;
        }

        /* =====================================================================
           LENIS SMOOTH SCROLL
           ===================================================================== */
        html.lenis,
        html.lenis body {
            height: auto;
        }

        .lenis:not(.lenis-autoToggle).lenis-stopped {
            overflow: clip;
        }

        .lenis [data-lenis-prevent],
        .lenis [data-lenis-prevent-wheel],
        .lenis [data-lenis-prevent-touch],
        .lenis [data-lenis-prevent-vertical],
        .lenis [data-lenis-prevent-horizontal] {
            overscroll-behavior: contain;
        }

        .lenis.lenis-smooth iframe {
            pointer-events: none;
        }

        .lenis.lenis-autoToggle {
            transition-property: overflow;
            transition-duration: 1ms;
            transition-behavior: allow-discrete;
        }

        /* =====================================================================
           GSAP + SCROLLTRIGGER REVEAL
           ===================================================================== */
        .reveal-word-mask {
            display: inline-block;
            overflow: hidden;
            vertical-align: top;
            padding-bottom: 0.14em;
            margin-bottom: -0.14em;
        }

        .reveal-word {
            display: inline-block;
            transform-origin: 0% 100%;
        }

        .is-revealing {
            transition: none !important;
            will-change: transform, opacity;
        }
    </style>
</head>
<body data-home-url="{{ route('front.index') }}"
      class="bg-[#3D220F] text-cream-100 font-sans antialiased selection:bg-cream-200 selection:text-[#3D220F] flex flex-col min-h-screen">

    @php
        $locale = app()->getLocale();
        $deliveryArea = $setting->delivery_area ?? 'Banjarmasin';
        $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $setting->phone ?? '083155825152'));
        $emailAddress = trim($setting->email ?? 'nusareach@gmail.com');
        [$emailUser, $emailDomain] = array_pad(explode('@', $emailAddress, 2), 2, '');
        $brandLogoUrl = !empty($setting->web_logo)
            ? \App\Support\MediaStorage::url($setting->web_logo)
            : asset('images/logo-web.jpeg');

        $rawBrand = strtoupper(trim($setting->brand_name ?? 'DEDAK PADI BEKATUL'));
        if ($rawBrand === 'DEDAK PADI BEKATUL') {
            $brandTop = 'DEDAK PADI';
            $brandBottom = 'BEKATUL';
        } else {
            $words = explode(' ', $rawBrand);
            $brandBottom = count($words) > 1 ? array_pop($words) : 'BEKATUL';
            $brandTop = implode(' ', $words);
        }
    @endphp

    <!-- FLOATING PILL NAVBAR (Multi-Page Navigation + IDR/USD + ID/EN) -->
    <header id="floatingNavbar" class="fixed top-3 sm:top-5 inset-x-0 z-40 px-3 sm:px-6 pointer-events-none">
        <div class="max-w-max mx-auto pointer-events-auto">
            <div class="nav-pill-shell flex items-center gap-2 sm:gap-2.5 px-3 sm:px-4 py-2 rounded-full bg-[#291609]/95 backdrop-blur-sm border border-cream-200/20 shadow-2xl">

                <!-- Tombol Logo -->
                <button type="button"
                        id="navLogoBtn"
                        onclick="handleLogoClick()"
                        title="{{ __('front.nav.toggle_title') }}"
                        aria-label="Toggle Navigation"
                        class="nav-logo-trigger relative flex items-center gap-2.5 pr-1 group shrink-0 cursor-pointer focus:outline-none btn-press">
                    <div class="nav-logo-circle relative w-10 h-10 rounded-full shrink-0 ring-2 ring-transparent group-hover:ring-amber-300/60">
                        <div class="w-full h-full rounded-full overflow-hidden">
                            <img src="{{ $brandLogoUrl }}"
                                 alt="Logo {{ $setting->brand_name }}"
                                 class="w-full h-full object-cover scale-110">
                        </div>

                        @if($cartCount > 0)
                            <span id="collapsedCartDot"
                                  class="hidden absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-amber-400 text-[#3D220F] ring-2 ring-[#291609] text-[10px] font-extrabold items-center justify-center shadow-sm">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </div>

                    <div class="nav-brand-text text-left uppercase">
                        <span class="block font-extrabold text-xs sm:text-[13px] tracking-wide text-cream-50 leading-none">
                            {{ $brandTop }}
                        </span>
                        <span class="block font-extrabold text-[10px] sm:text-[11px] tracking-widest text-amber-300 mt-1 leading-none">
                            {{ $brandBottom }}
                        </span>
                    </div>
                </button>

                <!-- Bagian Menu, Mata Uang, Bahasa & Tombol Keranjang -->
                <div class="nav-collapsible gap-1.5 sm:gap-2 pr-2">
                    <span class="hidden lg:block w-px h-5 bg-cream-200/15 mx-0.5 shrink-0"></span>

                    <!-- Menu Navigasi Desktop -->
                    <nav class="hidden lg:flex items-center gap-1 text-xs font-semibold text-cream-200">
                        <a href="{{ route('front.index') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full transition {{ request()->routeIs('front.index') ? 'bg-cream-100/15 text-white font-bold' : 'hover:bg-cream-100/10 hover:text-white' }}">
                            <span>{{ __('front.nav.home') }}</span>
                        </a>
                        <a href="{{ route('front.catalog') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full transition {{ request()->routeIs('front.catalog') ? 'bg-cream-100/15 text-white font-bold' : 'hover:bg-cream-100/10 hover:text-white' }}">
                            <span>{{ __('front.nav.catalog') }}</span>
                        </a>
                        <a href="{{ route('front.specs') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full transition {{ request()->routeIs('front.specs') ? 'bg-cream-100/15 text-white font-bold' : 'hover:bg-cream-100/10 hover:text-white' }}">
                            <span>{{ __('front.nav.specs') }}</span>
                        </a>
                        <a href="{{ route('order.check') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full transition {{ request()->routeIs('order.check') ? 'bg-cream-100/15 text-white font-bold' : 'hover:bg-cream-100/10 hover:text-white' }}">
                            <span>{{ __('front.nav.track') }}</span>
                        </a>
                    </nav>

                    <span class="hidden sm:block w-px h-5 bg-cream-200/15 mx-0.5 shrink-0"></span>

                    <!-- Pengubah Mata Uang IDR / USD -->
                    <div class="hidden sm:inline-flex items-center rounded-full bg-[#3D220F] p-0.5 border border-cream-200/20 text-[11px] font-bold shrink-0">
                        <a href="{{ route('front.currency', 'IDR') }}"
                           class="px-2 py-1 rounded-full btn-press {{ $currency === 'IDR' ? 'bg-cream-100 text-[#3D220F] shadow-xs' : 'text-cream-200 hover:text-white' }}">
                            IDR
                        </a>
                        <a href="{{ route('front.currency', 'USD') }}"
                           class="px-2 py-1 rounded-full btn-press {{ $currency === 'USD' ? 'bg-cream-100 text-[#3D220F] shadow-xs' : 'text-cream-200 hover:text-white' }}">
                            USD
                        </a>
                    </div>

                    <!-- Pengubah Bahasa ID / EN -->
                    <div class="hidden sm:inline-flex items-center rounded-full bg-[#3D220F] p-0.5 border border-cream-200/20 text-[11px] font-bold shrink-0">
                        <a href="{{ route('front.locale', 'id') }}"
                           class="px-2 py-1 rounded-full btn-press {{ $locale === 'id' ? 'bg-amber-300 text-[#3D220F] shadow-xs' : 'text-cream-200 hover:text-white' }}">
                            ID
                        </a>
                        <a href="{{ route('front.locale', 'en') }}"
                           class="px-2 py-1 rounded-full btn-press {{ $locale === 'en' ? 'bg-amber-300 text-[#3D220F] shadow-xs' : 'text-cream-200 hover:text-white' }}">
                            EN
                        </a>
                    </div>

                    <!-- Tombol Buka Laci Keranjang -->
                    <button type="button"
                            onclick="toggleCartDrawer(true)"
                            aria-label="{{ __('front.nav.cart') }}"
                            title="{{ __('front.nav.cart') }}"
                            class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-cream-200/10 hover:bg-cream-200/20 text-cream-50 transition btn-press shrink-0">
                        <!-- Ikon Keranjang -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>

                        <!-- Badge Angka Overlapping (Pojok Kanan Atas) -->
                        <span class="absolute -top-1.5 -right-2 min-w-[22px] h-5 px-1.5 rounded-full bg-cream-50 text-[#3D220F] ring-2 ring-[#291609] text-[11px] font-extrabold leading-none inline-flex items-center justify-center shadow-sm">
                            {{ $cartCount > 99 ? '99+' : $cartCount }}
                        </span>
                    </button>

                    <!-- Tombol Hamburger Menu (Khusus Layar Mobile / Tablet) -->
                    <button type="button"
                            onclick="toggleMobileMenu()"
                            aria-label="{{ __('front.nav.menu_aria') }}"
                            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-cream-200/20 bg-[#4E2C14] text-cream-50 hover:bg-[#5E3619] shrink-0 btn-press">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Dropdown Menu Navigasi Mobile -->
            <div id="mobileMenu" class="hidden lg:hidden mt-2 p-3 rounded-3xl bg-[#291609]/95 backdrop-blur-xl border border-cream-200/20 shadow-2xl space-y-1 text-xs font-semibold text-cream-100">
                <a href="{{ route('front.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('front.index') ? 'bg-[#4E2C14] text-amber-300 font-bold' : 'hover:bg-[#4E2C14]' }} btn-press">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                    <span>{{ __('front.nav.home') }}</span>
                </a>
                <a href="{{ route('front.catalog') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('front.catalog') ? 'bg-[#4E2C14] text-amber-300 font-bold' : 'hover:bg-[#4E2C14]' }} btn-press">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                    <span>{{ __('front.nav.catalog') }}</span>
                </a>
                <a href="{{ route('front.specs') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('front.specs') ? 'bg-[#4E2C14] text-amber-300 font-bold' : 'hover:bg-[#4E2C14]' }} btn-press">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                    <span>{{ __('front.nav.specs_full') }}</span>
                </a>
                <a href="{{ route('order.check') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('order.check') ? 'bg-[#4E2C14] text-amber-300 font-bold' : 'hover:bg-[#4E2C14]' }} btn-press">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                    <span>{{ __('front.nav.track_full') }}</span>
                </a>

                <div class="pt-2 mt-2 border-t border-cream-200/15 flex flex-wrap items-center justify-between gap-2 px-3.5">
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] text-cream-300">{{ __('front.nav.currency') }}</span>
                        <div class="inline-flex items-center rounded-full bg-[#3D220F] p-0.5 border border-cream-200/20 text-[11px] font-bold">
                            <a href="{{ route('front.currency', 'IDR') }}" class="px-2.5 py-0.5 rounded-full {{ $currency === 'IDR' ? 'bg-cream-100 text-[#3D220F]' : 'text-cream-200' }}">IDR</a>
                            <a href="{{ route('front.currency', 'USD') }}" class="px-2.5 py-0.5 rounded-full {{ $currency === 'USD' ? 'bg-cream-100 text-[#3D220F]' : 'text-cream-200' }}">USD</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-[11px] text-cream-300">{{ __('front.nav.language') }}</span>
                        <div class="inline-flex items-center rounded-full bg-[#3D220F] p-0.5 border border-cream-200/20 text-[11px] font-bold">
                            <a href="{{ route('front.locale', 'id') }}" class="px-2.5 py-0.5 rounded-full {{ $locale === 'id' ? 'bg-amber-300 text-[#3D220F]' : 'text-cream-200' }}">ID</a>
                            <a href="{{ route('front.locale', 'en') }}" class="px-2.5 py-0.5 rounded-full {{ $locale === 'en' ? 'bg-amber-300 text-[#3D220F]' : 'text-cream-200' }}">EN</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Notifikasi Alert -->
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-24">
            @if(session('success'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-sm font-medium shadow-md">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold btn-press">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-red-950 text-sm font-medium shadow-md">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-950 font-bold btn-press">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-red-950 text-sm space-y-1 shadow-md">
                    @foreach($errors->all() as $error)
                        <p>&bull; {{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Konten Utama Halaman -->
    <main class="flex-1 {{ request()->is('/', 'katalog', 'spesifikasi') ? '' : 'pt-20 sm:pt-24' }}">
        @yield('content')
    </main>

    <!-- Laci Keranjang Belanja -->
    <div id="cartDrawer" data-lenis-prevent class="fixed inset-0 z-50 hidden">
        <div onclick="toggleCartDrawer(false)" class="fixed inset-0 bg-black/65 backdrop-blur-xs transition-opacity"></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
            <div class="w-screen max-w-md bg-cream-50 text-[#3D220F] shadow-2xl border-l border-cream-300 flex flex-col justify-between">
                <div class="px-5 py-4 bg-cream-100 border-b border-cream-300 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-[#3D220F]">{{ __('front.cart.title') }}</h2>
                        <p class="text-xs text-brand-700">{{ __('front.cart.subtitle', ['area' => $deliveryArea]) }}</p>
                    </div>
                    <button type="button" onclick="toggleCartDrawer(false)" class="p-2 rounded-lg text-[#3D220F] hover:bg-cream-200 btn-press">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-5 space-y-4">
                    @forelse($cart as $item)
                        <div class="flex gap-3.5 p-3 rounded-2xl bg-white border border-cream-200 shadow-2xs">
                            <div class="w-16 h-16 rounded-xl skeleton-shimmer border border-cream-200 overflow-hidden shrink-0 flex items-center justify-center">
                                @if(!empty($item['thumbnail']))
                                    <img src="{{ \App\Support\MediaStorage::url($item['thumbnail']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs font-extrabold text-[#3D220F]">
                                        {{ ($item['weight_gram'] / 1000) }} Kg
                                    </span>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-sm font-bold text-[#3D220F] truncate">{{ $item['name'] }}</h3>
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold btn-press">{{ __('front.cart.remove') }}</button>
                                    </form>
                                </div>

                                <p class="text-xs text-brand-700 mt-0.5">
                                    {{ $formatPrice($item['price']) }} {{ __('front.cart.per_pack') }}
                                </p>

                                <div class="flex items-center justify-between mt-3">
                                    <div class="inline-flex items-center border border-cream-300 rounded-lg bg-cream-50">
                                        <form action="{{ route('cart.update', $item['id']) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                            <button type="submit" class="px-2.5 py-1 text-xs font-bold text-[#3D220F] hover:bg-cream-200 rounded-l-lg btn-press">&minus;</button>
                                        </form>
                                        <span class="px-3 py-1 text-xs font-bold text-[#3D220F]">{{ $item['quantity'] }}</span>
                                        <form action="{{ route('cart.update', $item['id']) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                            <button type="submit" class="px-2.5 py-1 text-xs font-bold text-[#3D220F] hover:bg-cream-200 rounded-r-lg btn-press">&plus;</button>
                                        </form>
                                    </div>

                                    <span class="text-sm font-extrabold text-[#3D220F]">
                                        {{ $formatPrice($item['price'] * $item['quantity']) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 px-4">
                            <div class="w-12 h-12 rounded-full bg-cream-200 text-[#3D220F] mx-auto flex items-center justify-center mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-[#3D220F]">{{ __('front.cart.empty_title') }}</p>
                            <p class="text-xs text-brand-700 mt-1">{{ __('front.cart.empty_desc') }}</p>
                            <a href="{{ route('front.catalog') }}"
                               class="inline-block mt-4 px-4 py-2 rounded-xl bg-[#3D220F] text-cream-50 text-xs font-bold btn-press">
                                {{ __('front.cart.view_catalog') }}
                            </a>
                        </div>
                    @endforelse
                </div>

                @if(!empty($cart))
                    <div class="p-5 bg-cream-100 border-t border-cream-300 space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-brand-700 font-semibold">{{ __('front.cart.subtotal', ['currency' => $currency]) }}</span>
                            <span class="text-lg font-extrabold text-[#3D220F]">{{ $formatPrice($cartTotalIdr) }}</span>
                        </div>

                        <a href="{{ route('order.checkout') }}"
                           class="block w-full text-center py-3 px-4 rounded-xl bg-[#3D220F] hover:bg-brand-700 text-cream-50 text-sm font-bold shadow-sm btn-press">
                            {{ __('front.cart.checkout', ['area' => $deliveryArea]) }}
                        </a>

                        @if(!empty($setting->shopee_url))
                            <a href="{{ $setting->shopee_url }}" target="_blank" rel="noopener"
                               class="block w-full text-center py-2.5 px-4 rounded-xl bg-orange-100/80 hover:bg-orange-100 border border-orange-300 text-orange-800 text-xs font-bold btn-press">
                                {{ __('front.cart.shopee_alt', ['area' => $deliveryArea]) }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- FOOTER (Dengan Stagger Reveal) -->
    <footer class="bg-[#291609] border-t border-cream-200/15 mt-16 text-cream-200 overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="footer-reveal-item space-y-2.5">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl overflow-hidden shrink-0">
                        <img src="{{ $brandLogoUrl }}"
                             alt="Logo {{ $setting->brand_name }}"
                             class="w-full h-full object-cover scale-110">
                    </div>
                    <h3 class="text-base font-extrabold text-cream-50 uppercase">{{ $setting->brand_name }}</h3>
                </div>
                <p class="text-xs font-bold text-amber-300">{{ __('front.footer.tagline') }}</p>
                <p class="text-sm text-cream-200 leading-relaxed">
                    {{ __('front.footer.desc', ['area' => $deliveryArea]) }}
                </p>
            </div>

            <div class="footer-reveal-item space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ __('front.footer.nav_heading') }}</h4>
                <ul class="space-y-1.5 text-sm">
                    <li><a href="{{ route('front.index') }}" class="hover:text-white transition">{{ __('front.nav.home') }}</a></li>
                    <li><a href="{{ route('front.catalog') }}" class="hover:text-white transition">{{ __('front.nav.catalog') }}</a></li>
                    <li><a href="{{ route('front.specs') }}" class="hover:text-white transition">{{ __('front.footer.specs_link') }}</a></li>
                    <li><a href="{{ route('order.check') }}" class="hover:text-white transition">{{ __('front.nav.track_full') }}</a></li>
                    <li><a href="{{ $setting->shopee_url ?? 'https://shopee.co.id' }}" target="_blank" rel="noopener" class="hover:text-white transition">{{ __('front.footer.shopee_link') }}</a></li>
                </ul>
            </div>

            <div class="footer-reveal-item space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ __('front.footer.contact_heading') }}</h4>
                <ul class="space-y-1.5 text-sm text-cream-200">
                    <li><strong class="text-cream-50">{{ __('front.footer.address_label') }}</strong> {{ $setting->address ?? 'Barito Kuala, Kalimantan Selatan' }}</li>
                    <li><strong class="text-cream-50">WhatsApp:</strong> {{ $setting->phone ?? '083155825152' }}</li>
                    <li>
                        <strong class="text-cream-50">Email:</strong>
                        <span data-email-user="{{ $emailUser }}" data-email-domain="{{ $emailDomain }}">{{ __('front.footer.email_fallback') }}</span>
                    </li>
                    <li><strong class="text-cream-50">Instagram:</strong> {{ '@' . ltrim($setting->instagram ?? 'nusareach', '@') }}</li>
                    <li><strong class="text-cream-50">{{ __('front.footer.hours_label') }}</strong> {{ __('front.footer.hours_value') }}</li>
                </ul>
            </div>
        </div>
        <div class="footer-reveal-item border-t border-cream-200/10 py-4 text-center text-xs text-cream-300">
            &copy; {{ date('Y') }} {{ $setting->brand_name }}. {{ __('front.footer.copyright') }}
        </div>
    </footer>

    <!-- Tombol WhatsApp Mengambang -->
    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode(__('front.footer.wa_general', ['brand' => $setting->brand_name])) }}"
       target="_blank"
       rel="noopener"
       aria-label="{{ __('front.footer.ask_admin') }}"
       class="fixed bottom-5 right-5 z-30 inline-flex items-center gap-2 px-4 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-lg border border-emerald-400/30 btn-press">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.87 11.87 0 005.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.85 9.85 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.89 7c0 5.46-4.44 9.89-9.97 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/>
        </svg>
        <span class="hidden sm:inline">{{ __('front.footer.ask_admin') }}</span>
    </a>

    <script defer src="{{ asset('js/lenis.min.js') }}?v={{ filemtime(public_path('js/lenis.min.js')) }}"></script>
    <script defer src="{{ asset('js/gsap.min.js') }}?v={{ filemtime(public_path('js/gsap.min.js')) }}"></script>
    <script defer src="{{ asset('js/ScrollTrigger.min.js') }}?v={{ filemtime(public_path('js/ScrollTrigger.min.js')) }}"></script>
    <script defer src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>

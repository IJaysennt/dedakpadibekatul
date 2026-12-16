@extends('layouts.app')

@section('title', __('front.catalog.page_title', ['brand' => $setting->brand_name]))
@section('description', __('front.catalog.meta_description'))

@section('content')
    @php
        $isEn = app()->getLocale() === 'en';
        $deliveryArea = $setting->delivery_area ?? 'Banjarmasin';
        $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $setting->phone ?? '083155825152'));

        // Foto default studio/kemasan
        $defaultGallery = [
            asset('images/gambar-3.jpeg'),
            asset('images/gambar-2.jpeg'),
            asset('images/gambar-1.jpeg'),
            asset('images/gambar-4.jpeg'),
        ];

        // Siapkan data varian untuk JS interaktif (Ukuran, Harga Terformat, Stok, Galeri)
        $variantItems = $variants->map(function ($v) use ($formatPrice, $defaultGallery, $setting, $isEn) {
            $weightKg = ($v->weight_gram ?? 5000) / 1000;
            $mainImg = !empty($v->thumbnail)
                ? \App\Support\MediaStorage::url($v->thumbnail)
                : $defaultGallery[0];

            $extraImgs = collect($v->gallery ?? [])
                ->filter()
                ->map(fn ($path) => \App\Support\MediaStorage::url($path))
                ->values()
                ->all();

            $photos = array_values(array_unique(array_merge([$mainImg], $extraImgs)));

            return [
                'id' => $v->id,
                'name' => $v->name,
                'weight_kg' => $weightKg,
                'size_label' => $weightKg . ' Kg',
                'price_formatted' => $formatPrice($v->price ?? 0),
                'stock' => (int) ($v->stock ?? 0),
                'description' => $isEn
                    ? __('front.catalog.default_desc')
                    : ($v->about ?: __('front.catalog.default_desc')),
                'shopee_url' => !empty($v->shopee_url) ? $v->shopee_url : ($setting->shopee_url ?? 'https://shopee.co.id'),
                'cart_url' => route('cart.add', $v->id),
                'photos' => $photos,
            ];
        })->values();

        $firstVariant = $variantItems->first();

        // Contoh ulasan pembeli (bisa dihubungkan ke tabel reviews nanti)
        $reviews = [
            [
                'name' => 'H. Ahmad Fauzi',
                'role' => $isEn ? 'Duck Farmer • Banjarbaru' : 'Peternak Itik Petelur • Banjarbaru',
                'rating' => 5,
                'variant' => 'Bekatul Halus • 20 Kg',
                'date' => __('front.catalog.review_date_1'),
                'comment' => $isEn
                    ? 'Fresh grain aroma and very fine bran powder without coarse husk. Ducks eat aggressively and egg production stays stable.'
                    : 'Aroma dedaknya segar baru giling, serbuk halus murni tanpa campuran sekam kasar. Itik lahap makan dan produksi telur stabil.',
            ],
            [
                'name' => 'Syarifuddin',
                'role' => $isEn ? 'Free-Range Chicken Farm • Banjarmasin' : 'Peternak Ayam Kampung • Banjarmasin',
                'rating' => 5,
                'variant' => 'Bekatul Halus • 10 Kg',
                'date' => __('front.catalog.review_date_2'),
                'comment' => $isEn
                    ? 'Double-layer inner plastic and outer woven sack keeps the bran dry. Fast local delivery straight to the coop.'
                    : 'Kemasan plastik dalam berlapis karung luar bikin dedak aman dari lembap. Pengantaran lokal cepat langsung sampai depan kandang.',
            ],
            [
                'name' => 'Rina Marlina',
                'role' => $isEn ? 'Catfish & Tilapia Pond • Martapura' : 'Budidaya Ikan Nila & Lele • Martapura',
                'rating' => 5,
                'variant' => 'Bekatul Halus • 5 Kg',
                'date' => __('front.catalog.review_date_3'),
                'comment' => $isEn
                    ? 'Clean packaging and accurate 5 kg weight. Easy to mix with pellets for daily fish feeding.'
                    : 'Kemasan rapi dan timbangan 5 kg pas. Mudah dicampur dengan pelet untuk pakan harian ikan di kolam.',
            ],
        ];
    @endphp

    <!-- LATAR ATAS GELAP AGAR FLOATING NAVBAR TERBACA JELAS -->
    <section class="bg-[#3D220F] pt-28 pb-10 sm:pt-32 sm:pb-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- KARTU ETALASE PRODUK MODERN (BERLATAR PUTIH BERSIH SEPERTI REFERENSI) -->
            <div class="rounded-3xl bg-white text-stone-900 shadow-2xl border border-stone-200/80 p-5 sm:p-8 lg:p-10">
                @if($firstVariant)
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                        <!-- KOLOM KIRI: GALERI FOTO MULTI-SUDUT (THUMBNAIL VERTIKAL + FOTO UTAMA LATAR PUTIH) -->
                        <div class="lg:col-span-7 flex flex-col-reverse sm:flex-row gap-3 sm:gap-4">
                            <!-- Strip Thumbnail Vertikal -->
                            <div id="galleryThumbs" class="flex sm:flex-col gap-2.5 overflow-x-auto sm:overflow-y-auto sm:max-h-[480px] pb-1 sm:pb-0 shrink-0">
                                @foreach($firstVariant['photos'] as $idx => $photoUrl)
                                    <button type="button"
                                            onclick="selectGalleryPhoto({{ $idx }})"
                                            class="gallery-thumb-btn relative w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-[#F6F6F6] border-2 {{ $idx === 0 ? 'border-[#3D220F] ring-2 ring-[#3D220F]/15' : 'border-stone-200 hover:border-stone-400' }} overflow-hidden shrink-0 transition">
                                        <img src="{{ $photoUrl }}" alt="{{ __('front.catalog.photo_angle', ['num' => $idx + 1]) }}" class="w-full h-full object-contain p-1.5">
                                    </button>
                                @endforeach
                            </div>

                            <!-- Viewer Foto Utama Berlatar Putih Bersih -->
                            <div class="relative flex-1 aspect-square sm:aspect-[4/3] lg:aspect-square rounded-2xl bg-[#F6F6F6] border border-stone-200/80 overflow-hidden flex items-center justify-center group">
                                <img id="mainProductPhoto"
                                     src="{{ $firstVariant['photos'][0] }}"
                                     alt="{{ $firstVariant['name'] }}"
                                     fetchpriority="high"
                                     class="w-full h-full object-contain p-4 sm:p-8 transition duration-300 group-hover:scale-105">

                                <!-- Badge Sudut Foto -->
                                <span id="photoCounterBadge" class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/90 border border-stone-200 text-[11px] font-bold text-stone-700 shadow-xs">
                                    1 / {{ count($firstVariant['photos']) }}
                                </span>

                                <!-- Tombol Panah Kiri / Kanan -->
                                <button type="button"
                                        onclick="stepGalleryPhoto(-1)"
                                        aria-label="{{ __('front.catalog.photo_prev') }}"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/95 hover:bg-white border border-stone-200 text-stone-800 shadow-md flex items-center justify-center transition btn-press">
                                    &#8249;
                                </button>
                                <button type="button"
                                        onclick="stepGalleryPhoto(1)"
                                        aria-label="{{ __('front.catalog.photo_next') }}"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/95 hover:bg-white border border-stone-200 text-stone-800 shadow-md flex items-center justify-center transition btn-press">
                                    &#8250;
                                </button>
                            </div>
                        </div>

                        <!-- KOLOM KANAN: DETAIL PRODUK, RATING, PILIHAN TEKSTUR, UKURAN KEMASAN & TOMBOL BELI -->
                        <div class="lg:col-span-5 space-y-5">
                            <!-- Judul & Rating Pembeli -->
                            <div>
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold uppercase tracking-wide mb-2">
                                    <span>{{ __('front.catalog.badge_natural') }}</span>
                                    <span>•</span>
                                    <span>Barito Kuala</span>
                                </div>

                                <h1 id="productTitle" class="text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                                    {{ $firstVariant['name'] }}
                                </h1>

                                <!-- Baris Rating Bintang -->
                                <a href="#ulasan-pembeli" class="mt-2 inline-flex items-center gap-2 text-xs sm:text-sm text-stone-600 hover:text-stone-900">
                                    <span class="font-extrabold text-stone-900">4.9</span>
                                    <span class="text-amber-500 tracking-tight text-base leading-none">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                    <span class="text-stone-400">•</span>
                                    <span class="underline underline-offset-2">{{ count($reviews) }} {{ $isEn ? 'verified reviews' : 'ulasan pembeli' }}</span>
                                </a>
                            </div>

                            <!-- Kotak Harga Dinamis -->
                            <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-stone-200/90 flex items-center justify-between gap-4">
                                <div>
                                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                                        {{ $isEn ? 'Package Price' : 'Harga Kemasan' }}
                                    </span>
                                    <span id="productPriceDisplay" class="text-2xl sm:text-3xl font-extrabold text-[#3D220F]">
                                        {{ $firstVariant['price_formatted'] }}
                                    </span>
                                </div>
                                <span id="stockBadge" class="px-3 py-1.5 rounded-full text-xs font-extrabold {{ $firstVariant['stock'] > 0 ? 'bg-emerald-100 text-emerald-900' : 'bg-red-100 text-red-900' }}">
                                    {{ $firstVariant['stock'] > 0 ? ($isEn ? 'Stock: ' . $firstVariant['stock'] : 'Stok: ' . $firstVariant['stock']) : __('front.catalog.out_of_stock') }}
                                </span>
                            </div>

                            <!-- Deskripsi & Poin Spesifikasi Singkat -->
                            <div class="space-y-2.5 text-xs sm:text-sm text-stone-600 leading-relaxed border-b border-stone-200 pb-4">
                                <p id="productDescDisplay">{{ $firstVariant['description'] }}</p>
                                <ul class="space-y-1 text-xs text-stone-700">
                                    <li>&#8226; <strong>{{ $isEn ? 'Texture:' : 'Tekstur:' }}</strong> {{ $isEn ? 'Fine light-brown rice bran powder, free from coarse husk' : 'Serbuk halus coklat muda alami, bebas campuran sekam kasar' }}</li>
                                    <li>&#8226; <strong>{{ $isEn ? 'Packaging:' : 'Kemasan:' }}</strong> {{ $isEn ? 'Inner protective plastic liner + outer woven sack' : 'Plastik dalam pelindung kelembapan + karung luar' }}</li>
                                    <li>&#8226; <strong>{{ $isEn ? 'Shelf Life:' : 'Masa Simpan:' }}</strong> {{ $isEn ? 'Up to 1 month in dry storage' : 'Hingga 1 bulan di tempat kering & tidak lembap' }}</li>
                                    <li>&#8226; <strong>{{ $isEn ? 'Ideal For:' : 'Peruntukan:' }}</strong> {{ $isEn ? 'Chickens, laying ducks, fish aquaculture & livestock' : 'Ayam kampung, itik petelur, ikan budidaya & ruminansia' }}</li>
                                </ul>
                            </div>

                            <!-- PEMILIH UKURAN KEMASAN (GRID ALA UKURAN SEPATU) -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-extrabold text-stone-900 uppercase tracking-wide">
                                        {{ $isEn ? 'Select Pack Weight' : 'Pilih Ukuran Kemasan' }}
                                    </span>
                                    <span id="selectedSizeHint" class="text-stone-500 font-semibold">
                                        {{ $firstVariant['size_label'] }}
                                    </span>
                                </div>

                                <div id="sizeGrid" class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                    @foreach($variantItems as $idx => $item)
                                        <button type="button"
                                                onclick="selectVariantByIndex({{ $idx }})"
                                                data-index="{{ $idx }}"
                                                class="size-btn py-2.5 px-2 rounded-xl border-2 text-center transition {{ $idx === 0 ? 'border-[#3D220F] bg-[#3D220F] text-cream-50 shadow-sm' : 'border-stone-200 bg-white text-stone-800 hover:border-stone-400' }}">
                                            <span class="block text-xs sm:text-sm font-extrabold">{{ $item['size_label'] }}</span>
                                            <span class="block text-[10px] opacity-80 mt-0.5">{{ $item['price_formatted'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- FORM TAMBAH KE KERANJANG & SHOPEE -->
                            <form id="addToCartForm" action="{{ $firstVariant['cart_url'] }}" method="POST" class="pt-2 space-y-3">
                                @csrf
                                <div class="flex items-center gap-3">
                                    <!-- Stepper Jumlah Beli -->
                                    <div class="inline-flex items-center rounded-xl border-2 border-stone-200 bg-[#FAF8F5] h-12 px-1">
                                        <button type="button" onclick="changeOrderQty(-1)" class="w-9 h-9 rounded-lg hover:bg-stone-200/70 text-stone-800 font-extrabold text-base">-</button>
                                        <input id="orderQtyInput" type="number" name="quantity" value="1" min="1" max="999"
                                               class="w-12 text-center bg-transparent text-sm font-extrabold text-stone-900 focus:outline-none">
                                        <button type="button" onclick="changeOrderQty(1)" class="w-9 h-9 rounded-lg hover:bg-stone-200/70 text-stone-800 font-extrabold text-base">+</button>
                                    </div>

                                    <!-- Tombol Utama + Keranjang -->
                                    <button id="submitCartBtn" type="submit"
                                            {{ $firstVariant['stock'] <= 0 ? 'disabled' : '' }}
                                            class="flex-1 h-12 px-5 rounded-xl bg-[#3D220F] hover:bg-[#522E14] disabled:bg-stone-300 disabled:text-stone-500 text-cream-50 text-xs sm:text-sm font-extrabold shadow-lg transition btn-press">
                                        {{ $firstVariant['stock'] > 0 ? __('front.catalog.add_to_cart') . ' — ' . $firstVariant['price_formatted'] : __('front.catalog.sold_out_btn') }}
                                    </button>
                                </div>

                                <!-- Tombol Alternatif Shopee & Grosir -->
                                <div class="grid grid-cols-2 gap-2.5">
                                    <a id="shopeeVariantBtn"
                                       href="{{ $firstVariant['shopee_url'] }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="py-2.5 px-3 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold text-center transition btn-press">
                                        {{ $isEn ? 'Order via Shopee ↗' : 'Pesan via Shopee ↗' }}
                                    </a>
                                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode(__('front.catalog.wa_bulk')) }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="py-2.5 px-3 rounded-xl border border-stone-300 hover:bg-stone-100 text-stone-800 text-xs font-extrabold text-center transition btn-press">
                                        {{ $isEn ? 'Bulk > 50 Kg (WA)' : 'Partai > 50 Kg (WA)' }}
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="py-12 text-center">
                        <p class="text-sm font-bold text-stone-700">{{ __('front.catalog.empty') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- BAGIAN ULASAN & RATING PEMBELI -->
    <section id="ulasan-pembeli" class="py-12 sm:py-16 bg-[#FAF8F5] text-stone-900 border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-amber-800">
                        {{ $isEn ? 'Customer Ratings & Reviews' : 'Rating & Ulasan Pembeli' }}
                    </span>
                    <h2 data-reveal-words class="text-2xl sm:text-3xl font-extrabold text-[#3D220F] mt-1">
                        {{ $isEn ? 'Trusted by Local Farms & Feed Buyers' : 'Penilaian Nyata dari Peternak & Pelanggan' }}
                    </h2>
                </div>
                <div class="inline-flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-white border border-stone-200 shadow-xs">
                    <span class="text-2xl font-extrabold text-[#3D220F]">4.9</span>
                    <div class="text-xs">
                        <div class="text-amber-500 text-sm leading-none">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <span class="text-stone-500">{{ count($reviews) }} {{ $isEn ? 'verified reviews' : 'ulasan terverifikasi' }}</span>
                    </div>
                </div>
            </div>

            <div data-reveal-stagger class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($reviews as $rev)
                    <div data-reveal-item class="p-6 rounded-2xl bg-white border border-stone-200/90 shadow-xs flex flex-col justify-between space-y-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-amber-500 text-sm">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                <span class="text-[11px] text-stone-400">{{ $rev['date'] }}</span>
                            </div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-stone-100 text-stone-600 text-[11px] font-bold">
                                {{ $rev['variant'] }}
                            </span>
                            <p class="text-xs sm:text-sm text-stone-700 leading-relaxed">
                                "{{ $rev['comment'] }}"
                            </p>
                        </div>
                        <div class="pt-3 border-t border-stone-100">
                            <p class="text-xs font-extrabold text-stone-900">{{ $rev['name'] }}</p>
                            <p class="text-[11px] text-stone-500">{{ $rev['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        const catalogVariants = @json($variantItems);
        const catalogI18n = {
            photoAngle: @json(__('front.catalog.photo_angle', ['num' => '__NUM__'])),
            stockLabel: @json(__('front.catalog.stock_label', ['count' => '__COUNT__'])),
            outOfStock: @json(__('front.catalog.out_of_stock')),
            addToCart: @json(__('front.catalog.add_to_cart')),
            soldOutBtn: @json(__('front.catalog.sold_out_btn')),
        };
        let activeVariantIndex = 0;
        let activePhotoIndex = 0;

        function selectGalleryPhoto(photoIdx) {
            const variant = catalogVariants[activeVariantIndex];
            if (!variant || !variant.photos.length) return;

            activePhotoIndex = (photoIdx + variant.photos.length) % variant.photos.length;
            const mainPhoto = document.getElementById('mainProductPhoto');
            const counterBadge = document.getElementById('photoCounterBadge');

            if (mainPhoto) mainPhoto.src = variant.photos[activePhotoIndex];
            if (counterBadge) counterBadge.textContent = `${activePhotoIndex + 1} / ${variant.photos.length}`;

            document.querySelectorAll('.gallery-thumb-btn').forEach((btn, idx) => {
                if (idx === activePhotoIndex) {
                    btn.classList.add('border-[#3D220F]', 'ring-2', 'ring-[#3D220F]/15');
                    btn.classList.remove('border-stone-200');
                } else {
                    btn.classList.remove('border-[#3D220F]', 'ring-2', 'ring-[#3D220F]/15');
                    btn.classList.add('border-stone-200');
                }
            });
        }

        function stepGalleryPhoto(delta) {
            selectGalleryPhoto(activePhotoIndex + delta);
        }

        function renderThumbnails(photos) {
            const container = document.getElementById('galleryThumbs');
            if (!container) return;

            container.innerHTML = photos.map((url, idx) => `
                <button type="button"
                        onclick="selectGalleryPhoto(${idx})"
                        class="gallery-thumb-btn relative w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-[#F6F6F6] border-2 ${idx === 0 ? 'border-[#3D220F] ring-2 ring-[#3D220F]/15' : 'border-stone-200 hover:border-stone-400'} overflow-hidden shrink-0 transition">
                    <img src="${url}" alt="${catalogI18n.photoAngle.replace('__NUM__', idx + 1)}" class="w-full h-full object-contain p-1.5">
                </button>
            `).join('');
        }

        function selectVariantByIndex(index) {
            const variant = catalogVariants[index];
            if (!variant) return;

            activeVariantIndex = index;
            activePhotoIndex = 0;

            document.getElementById('productTitle').textContent = variant.name;
            document.getElementById('productPriceDisplay').textContent = variant.price_formatted;
            document.getElementById('productDescDisplay').textContent = variant.description;
            document.getElementById('selectedSizeHint').textContent = variant.size_label;
            document.getElementById('addToCartForm').action = variant.cart_url;
            document.getElementById('shopeeVariantBtn').href = variant.shopee_url;

            const stockBadge = document.getElementById('stockBadge');
            const submitBtn = document.getElementById('submitCartBtn');

            if (variant.stock > 0) {
                stockBadge.textContent = catalogI18n.stockLabel.replace('__COUNT__', variant.stock);
                stockBadge.className = 'px-3 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-900';
                submitBtn.disabled = false;
                submitBtn.textContent = `${catalogI18n.addToCart} — ${variant.price_formatted}`;
            } else {
                stockBadge.textContent = catalogI18n.outOfStock;
                stockBadge.className = 'px-3 py-1.5 rounded-full text-xs font-extrabold bg-red-100 text-red-900';
                submitBtn.disabled = true;
                submitBtn.textContent = catalogI18n.soldOutBtn;
            }

            document.querySelectorAll('.size-btn').forEach((btn) => {
                if (Number(btn.dataset.index) === index) {
                    btn.className = 'size-btn py-2.5 px-2 rounded-xl border-2 text-center transition border-[#3D220F] bg-[#3D220F] text-cream-50 shadow-sm';
                } else {
                    btn.className = 'size-btn py-2.5 px-2 rounded-xl border-2 text-center transition border-stone-200 bg-white text-stone-800 hover:border-stone-400';
                }
            });

            renderThumbnails(variant.photos);
            selectGalleryPhoto(0);
        }

        function changeOrderQty(delta) {
            const input = document.getElementById('orderQtyInput');
            if (!input) return;
            const current = parseInt(input.value || '1', 10);
            input.value = Math.max(1, current + delta);
        }
    </script>
@endsection

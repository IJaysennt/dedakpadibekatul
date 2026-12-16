@extends('layouts.app')

@section('title', __('front.checkout.page_title', ['area' => $setting->delivery_area ?? 'Banjarmasin', 'brand' => $setting->brand_name]))
@section('robots', 'noindex, nofollow')

@section('content')
    @php
        $deliveryArea = $setting->delivery_area ?? 'Banjarmasin';
        $totalWeightGram = collect($cart)->sum(fn ($item) => ($item['weight_gram'] ?? 0) * $item['quantity']);
        $totalWeightLabel = $totalWeightGram >= 1000
            ? number_format($totalWeightGram / 1000, ($totalWeightGram % 1000 === 0 ? 0 : 1), ',', '.') . ' Kg'
            : $totalWeightGram . ' gram';
    @endphp

    <section class="py-8 sm:py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Breadcrumb & Judul Halaman -->
            <div class="mb-6 sm:mb-8">
                <a href="{{ route('front.catalog') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-cream-200 hover:text-white transition btn-press">
                    <span>{{ __('front.checkout.back_to_catalog') }}</span>
                </a>
                <h1 data-reveal-words="load" class="text-2xl sm:text-3xl font-extrabold text-cream-50 mt-2">
                    {{ __('front.checkout.title', ['area' => $deliveryArea]) }}
                </h1>
                <p class="text-xs sm:text-sm text-cream-200 mt-1">
                    {{ __('front.checkout.subtitle', ['area' => $deliveryArea]) }}
                </p>
            </div>

            <!-- Banner Info Area Pengiriman -->
            <div class="mb-6 p-4 rounded-2xl bg-[#4E2C14] border border-cream-200/25 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start sm:items-center gap-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-cream-100 text-[#3D220F] text-xs font-extrabold shrink-0">
                        {{ __('front.checkout.info_badge') }}
                    </span>
                    <p class="text-xs sm:text-sm text-cream-100">
                        {!! __('front.checkout.info_text', ['area' => e($deliveryArea)]) !!}
                    </p>
                </div>
                <a href="{{ $setting->shopee_url ?? 'https://shopee.co.id' }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold shrink-0 btn-press">
                    {{ __('front.checkout.shopee_btn') }}
                </a>
            </div>

            <!-- Form Checkout -->
            <form id="checkoutForm"
                  action="{{ route('order.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  onsubmit="activateSubmitLoading()"
                  class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                @csrf

                <!-- KOLOM KIRI: DATA PENERIMA & METODE PEMBAYARAN -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- Bagian 1: Informasi Penerima -->
                    <div class="p-5 sm:p-7 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-lg space-y-5">
                        <div class="border-b border-cream-200 pb-3">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#3D220F]">{{ __('front.checkout.section_1_title') }}</h2>
                            <p class="text-xs text-brand-700 mt-0.5">{{ __('front.checkout.section_1_desc') }}</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                                    {{ __('front.checkout.name_label') }} <span class="text-red-600">*</span>
                                </label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="{{ __('front.checkout.name_placeholder') }}"
                                       required
                                       class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-red-500' : 'border-cream-300' }} bg-white text-sm text-[#3D220F] focus:outline-none focus:border-[#3D220F] transition">
                                @error('name')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                                    {{ __('front.checkout.phone_label') }} <span class="text-red-600">*</span>
                                </label>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="{{ __('front.checkout.phone_placeholder') }}"
                                       required
                                       class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('phone') ? 'border-red-500' : 'border-cream-300' }} bg-white text-sm text-[#3D220F] focus:outline-none focus:border-[#3D220F] transition">
                                @error('phone')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                                {{ __('front.checkout.city_label', ['area' => $deliveryArea]) }} <span class="text-red-600">*</span>
                            </label>
                            <select id="city"
                                    name="city"
                                    required
                                    class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('city') ? 'border-red-500' : 'border-cream-300' }} bg-white text-sm text-[#3D220F] focus:outline-none focus:border-[#3D220F] transition">
                                <option value="">{{ __('front.checkout.city_placeholder', ['area' => $deliveryArea]) }}</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district }}" {{ old('city') === $district ? 'selected' : '' }}>
                                        {{ $district }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="address" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                                {{ __('front.checkout.address_label') }} <span class="text-red-600">*</span>
                            </label>
                            <textarea id="address"
                                      name="address"
                                      rows="3"
                                      required
                                      placeholder="{{ __('front.checkout.address_placeholder') }}"
                                      class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('address') ? 'border-red-500' : 'border-cream-300' }} bg-white text-sm text-[#3D220F] focus:outline-none focus:border-[#3D220F] transition">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                                {{ __('front.checkout.notes_label') }} <span class="font-normal text-brand-600">{{ __('front.checkout.optional') }}</span>
                            </label>
                            <input type="text"
                                   id="notes"
                                   name="notes"
                                   value="{{ old('notes') }}"
                                   placeholder="{{ __('front.checkout.notes_placeholder') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-cream-300 bg-white text-sm text-[#3D220F] focus:outline-none focus:border-[#3D220F] transition">
                        </div>
                    </div>

                    <!-- Bagian 2: Metode Pembayaran -->
                    <div class="p-5 sm:p-7 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-lg space-y-5">
                        <div class="border-b border-cream-200 pb-3">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#3D220F]">{{ __('front.checkout.section_2_title') }}</h2>
                            <p class="text-xs text-brand-700 mt-0.5">{{ __('front.checkout.section_2_desc') }}</p>
                        </div>

                        @php
                            $selectedPayment = old('payment_method', 'cod');
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <label class="relative flex items-start gap-3 p-4 rounded-2xl border border-cream-300 bg-white cursor-pointer hover:border-[#3D220F] transition btn-press">
                                <input type="radio"
                                       name="payment_method"
                                       value="cod"
                                       {{ $selectedPayment === 'cod' ? 'checked' : '' }}
                                       onchange="toggleTransferProof(false)"
                                       class="mt-1 text-[#3D220F] focus:ring-[#3D220F]">
                                <div>
                                    <span class="block text-sm font-bold text-[#3D220F]">{{ __('front.checkout.cod_title') }}</span>
                                    <span class="block text-xs text-brand-700 mt-0.5">{{ __('front.checkout.cod_desc') }}</span>
                                </div>
                            </label>

                            <label class="relative flex items-start gap-3 p-4 rounded-2xl border border-cream-300 bg-white cursor-pointer hover:border-[#3D220F] transition btn-press">
                                <input type="radio"
                                       name="payment_method"
                                       value="transfer"
                                       {{ $selectedPayment === 'transfer' ? 'checked' : '' }}
                                       onchange="toggleTransferProof(true)"
                                       class="mt-1 text-[#3D220F] focus:ring-[#3D220F]">
                                <div>
                                    <span class="block text-sm font-bold text-[#3D220F]">{{ __('front.checkout.transfer_title') }}</span>
                                    <span class="block text-xs text-brand-700 mt-0.5">{{ __('front.checkout.transfer_desc') }}</span>
                                </div>
                            </label>
                        </div>

                        <div id="transferProofBox" class="{{ $selectedPayment === 'transfer' ? '' : 'hidden' }} p-4 sm:p-5 rounded-2xl bg-cream-100 border border-cream-300 space-y-4">
                            <div class="text-xs sm:text-sm text-brand-800 space-y-1">
                                <p class="font-extrabold text-[#3D220F]">{{ __('front.checkout.transfer_instruction_title') }}</p>
                                <p>{!! __('front.checkout.transfer_instruction_body', ['brand' => e($setting->brand_name), 'instagram' => e($setting->instagram ?? 'nusareach'), 'phone' => e($setting->phone ?? '083155825152')]) !!}</p>
                            </div>

                            <div>
                                <label for="proof" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                                    {{ __('front.checkout.proof_label') }} <span class="text-red-600">*</span>
                                </label>
                                <input type="file"
                                       id="proof"
                                       name="proof"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-xs text-[#3D220F] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#3D220F] file:text-cream-50 hover:file:bg-brand-700 cursor-pointer">
                                <p class="text-[11px] text-brand-600 mt-1">{{ __('front.checkout.proof_hint') }}</p>
                                @error('proof')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: RINGKASAN PESANAN -->
                <div class="lg:col-span-5 lg:sticky lg:top-24">
                    <div class="p-5 sm:p-6 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-lg space-y-5">
                        <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#3D220F]">{{ __('front.checkout.summary_title') }}</h2>
                            <button type="button"
                                    onclick="toggleCartDrawer(true)"
                                    class="text-xs font-bold text-brand-700 hover:text-[#3D220F] underline btn-press">
                                {{ __('front.checkout.edit_cart') }}
                            </button>
                        </div>

                        <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                            @foreach($cart as $item)
                                @php
                                    $itemWeight = ($item['weight_gram'] ?? 0) >= 1000
                                        ? (($item['weight_gram'] / 1000) . ' Kg')
                                        : (($item['weight_gram'] ?? 0) . ' gr');
                                @endphp
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-11 h-11 rounded-xl skeleton-shimmer border border-cream-300 flex items-center justify-center shrink-0 overflow-hidden">
                                            @if(!empty($item['thumbnail']))
                                                <img src="{{ \App\Support\MediaStorage::url($item['thumbnail']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-[11px] font-extrabold text-[#3D220F]">{{ $itemWeight }}</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#3D220F] truncate">{{ $item['name'] }}</p>
                                            <p class="text-xs text-brand-700">{{ $item['quantity'] }} &times; {{ $formatPrice($item['price']) }}</p>
                                        </div>
                                    </div>

                                    <span class="font-extrabold text-[#3D220F] shrink-0">
                                        {{ $formatPrice($item['price'] * $item['quantity']) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-cream-200 pt-4 space-y-2 text-xs sm:text-sm">
                            <div class="flex justify-between text-brand-700">
                                <span>{{ __('front.checkout.total_packs') }}</span>
                                <span class="font-bold text-[#3D220F]">{{ __('front.checkout.packs_value', ['count' => $cartCount, 'weight' => $totalWeightLabel]) }}</span>
                            </div>
                            <div class="flex justify-between text-brand-700">
                                <span>{{ __('front.checkout.delivery_area_label') }}</span>
                                <span class="font-bold text-emerald-700">{{ __('front.checkout.delivery_area_value', ['area' => $deliveryArea]) }}</span>
                            </div>
                            <div class="flex justify-between text-brand-700">
                                <span>{{ __('front.checkout.active_currency') }}</span>
                                <span class="font-bold text-[#3D220F]">{{ $currency }} (1 USD = Rp {{ number_format($usdRate, 0, ',', '.') }})</span>
                            </div>

                            <div class="border-t border-cream-200 pt-3 flex items-baseline justify-between">
                                <span class="text-sm font-extrabold text-[#3D220F]">{{ __('front.checkout.grand_total') }}</span>
                                <div class="text-right">
                                    <span class="block text-xl sm:text-2xl font-extrabold text-[#3D220F]">
                                        {{ $formatPrice($cartTotalIdr) }}
                                    </span>
                                    @if($currency === 'USD')
                                        <span class="block text-[11px] text-brand-600">
                                            {{ __('front.checkout.idr_equivalent', ['amount' => 'Rp ' . number_format($cartTotalIdr, 0, ',', '.')]) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Buat Pesanan dengan Shimmer Loading saat Submit -->
                        <button type="submit"
                                id="submitOrderBtn"
                                class="w-full py-3.5 px-5 rounded-xl bg-[#3D220F] hover:bg-brand-700 text-cream-50 text-sm font-bold shadow-md btn-press">
                            {{ __('front.checkout.submit_btn') }}
                        </button>

                        <p class="text-[11px] text-center text-brand-600 leading-relaxed">
                            {{ __('front.checkout.disclaimer') }}
                        </p>
                    </div>
                </div>

            </form>
        </div>
    </section>

    <script>
        function toggleTransferProof(isTransfer) {
            const box = document.getElementById('transferProofBox');
            const input = document.getElementById('proof');
            if (!box) return;

            if (isTransfer) {
                box.classList.remove('hidden');
                if (input) input.setAttribute('required', 'required');
            } else {
                box.classList.add('hidden');
                if (input) input.removeAttribute('required');
            }
        }

        function activateSubmitLoading() {
            const btn = document.getElementById('submitOrderBtn');
            if (!btn) return;
            btn.disabled = true;
            btn.classList.remove('bg-[#3D220F]', 'hover:bg-brand-700', 'text-cream-50');
            btn.classList.add('skeleton-shimmer', 'text-[#3D220F]', 'border', 'border-cream-300', 'cursor-wait');
            btn.innerText = @json(__('front.checkout.submit_loading'));
        }
    </script>
@endsection

@extends('layouts.app')

@section('title', __('front.check_order.page_title', ['brand' => $setting->brand_name]))
@section('robots', 'noindex, nofollow')

@section('content')
    @php
        $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $setting->phone ?? '083155825152'));
        $deliveryArea = $setting->delivery_area ?? 'Banjarmasin';
    @endphp

    <section class="py-8 sm:py-14">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Header & Form Pencarian Pesanan -->
            <div class="p-6 sm:p-8 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-lg space-y-6">
                <div class="text-center max-w-lg mx-auto space-y-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">{{ __('front.check_order.eyebrow') }}</span>
                    <h1 data-reveal-words="load" class="text-2xl sm:text-3xl font-extrabold text-[#3D220F]">{{ __('front.check_order.title') }}</h1>
                    <p class="text-xs sm:text-sm text-brand-700">
                        {!! __('front.check_order.subtitle', ['area' => e($deliveryArea)]) !!}
                    </p>
                </div>

                <form action="{{ route('order.check.result') }}"
                      method="POST"
                      onsubmit="activateCheckLoading()"
                      class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    @csrf

                    <div class="sm:col-span-5">
                        <label for="booking_trx_id" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                            {{ __('front.check_order.code_label') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text"
                               id="booking_trx_id"
                               name="booking_trx_id"
                               value="{{ old('booking_trx_id', request('booking_trx_id', $order?->booking_trx_id)) }}"
                               placeholder="{{ __('front.check_order.code_placeholder') }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('booking_trx_id') ? 'border-red-500' : 'border-cream-300' }} bg-white text-sm font-semibold uppercase text-[#3D220F] focus:outline-none focus:border-[#3D220F] transition">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="phone" class="block text-xs font-bold text-[#3D220F] mb-1.5">
                            {{ __('front.check_order.phone_label') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="tel"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $order?->phone) }}"
                               placeholder="{{ __('front.check_order.phone_placeholder') }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('phone') ? 'border-red-500' : 'border-cream-300' }} bg-white text-sm text-[#3D220F] focus:outline-none focus:border-[#3D220F] transition">
                    </div>

                    <div class="sm:col-span-3">
                        <button type="submit"
                                id="checkOrderBtn"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#3D220F] hover:bg-brand-700 text-cream-50 text-sm font-bold shadow-xs btn-press">
                            {{ __('front.check_order.submit_btn') }}
                        </button>
                    </div>
                </form>

                <!-- Skeleton Shimmer Placeholder Saat Mencari Data Pesanan -->
                <div id="checkSkeletonLoader" class="hidden space-y-3 pt-2">
                    <div class="h-5 w-40 rounded-lg skeleton-shimmer"></div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="h-14 rounded-2xl skeleton-shimmer"></div>
                        <div class="h-14 rounded-2xl skeleton-shimmer"></div>
                        <div class="h-14 rounded-2xl skeleton-shimmer"></div>
                        <div class="h-14 rounded-2xl skeleton-shimmer"></div>
                    </div>
                    <div class="h-20 rounded-2xl skeleton-shimmer"></div>
                </div>
            </div>

            <!-- Hasil Pencarian Jika Pesanan Ditemukan -->
            @if($order)
                @php
                    $steps = [
                        'pending' => __('front.check_order.step_pending'),
                        'processing' => __('front.check_order.step_processing'),
                        'delivering' => __('front.check_order.step_delivering'),
                        'completed' => __('front.check_order.step_completed'),
                    ];
                    $stepKeys = array_keys($steps);
                    $currentStepIndex = array_search($order->status, $stepKeys, true);
                @endphp

                <div class="p-6 sm:p-8 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-lg space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-cream-200 pb-4">
                        <div>
                            <span class="text-xs font-bold text-brand-600">{{ __('front.check_order.trx_code') }}</span>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-[#3D220F]">{{ $order->booking_trx_id }}</h2>
                            <p class="text-xs text-brand-600 mt-0.5">{{ __('front.check_order.ordered_at', ['date' => $order->created_at->format('d M Y, H:i')]) }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->is_paid ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                                {{ $order->is_paid ? __('front.check_order.paid') : ($order->payment_method === 'cod' ? __('front.check_order.cod_unpaid') : __('front.check_order.awaiting_verify')) }}
                            </span>
                        </div>
                    </div>

                    @if($order->status === 'cancelled')
                        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-xs sm:text-sm">
                            <strong>{{ __('front.check_order.cancelled_label') }}</strong> {{ __('front.check_order.cancelled_desc') }}
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($steps as $key => $label)
                                @php
                                    $index = array_search($key, $stepKeys, true);
                                    $isPassed = $currentStepIndex !== false && $index <= $currentStepIndex;
                                    $isCurrent = $order->status === $key;
                                @endphp
                                <div class="p-3.5 rounded-2xl border transition {{ $isPassed ? 'bg-[#3D220F] border-[#3D220F] text-cream-50' : 'bg-white border-cream-200 text-brand-500' }}">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-[11px] font-bold">{{ __('front.check_order.step_label', ['num' => $index + 1]) }}</span>
                                        @if($isPassed)
                                            <span class="text-xs font-extrabold">&#10003;</span>
                                        @endif
                                    </div>
                                    <p class="text-xs font-bold leading-snug {{ $isCurrent ? 'underline decoration-cream-200 underline-offset-4' : '' }}">
                                        {{ $label }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-white border border-cream-200 text-xs sm:text-sm">
                        <div>
                            <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.check_order.recipient') }}</span>
                            <p class="font-bold text-[#3D220F] mt-0.5">{{ $order->name }}</p>
                            <p class="text-brand-700">{{ $order->phone }}</p>
                        </div>

                        <div>
                            <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.check_order.destination') }}</span>
                            <p class="font-bold text-[#3D220F] mt-0.5">{{ $order->city }}</p>
                            <p class="text-brand-700">{{ $order->address }}</p>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-600">{{ __('front.check_order.items_heading') }}</h3>
                        <div class="divide-y divide-cream-200 border border-cream-200 rounded-2xl overflow-hidden">
                            @foreach($order->orderItems as $item)
                                <div class="p-3.5 bg-white flex items-center justify-between gap-3 text-xs sm:text-sm">
                                    <div>
                                        <p class="font-bold text-[#3D220F]">{{ $item->productVariant?->name ?? __('front.check_order.fallback_variant') }}</p>
                                        <p class="text-xs text-brand-700">{{ $item->quantity }} &times; {{ $formatPrice($item->price) }}</p>
                                    </div>
                                    <span class="font-extrabold text-[#3D220F]">{{ $formatPrice($item->sub_total_amount) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-3 border-t border-cream-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="block text-xs text-brand-700">{{ __('front.check_order.total_bill') }}</span>
                            <span class="text-xl sm:text-2xl font-extrabold text-[#3D220F]">
                                {{ $formatPrice($order->grand_total_amount) }}
                            </span>
                        </div>

                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode(__('front.check_order.wa_message', ['brand' => $setting->brand_name, 'code' => $order->booking_trx_id])) }}"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold btn-press">
                            {{ __('front.check_order.wa_btn') }}
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </section>

    <script>
        function activateCheckLoading() {
            const btn = document.getElementById('checkOrderBtn');
            const skeleton = document.getElementById('checkSkeletonLoader');
            if (btn) {
                btn.disabled = true;
                btn.innerText = @json(__('front.check_order.submit_loading'));
            }
            if (skeleton) {
                skeleton.classList.remove('hidden');
            }
        }
    </script>
@endsection

@extends('layouts.app')

@section('title', __('front.success.page_title', ['code' => $order->booking_trx_id, 'brand' => $setting->brand_name]))
@section('robots', 'noindex, nofollow')

@section('content')
    @php
        $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $setting->phone ?? '083155825152'));
        $deliveryArea = $setting->delivery_area ?? 'Banjarmasin';

        $statusLabels = [
            'pending' => ['label' => __('front.success.status_pending'), 'class' => 'bg-amber-100 text-amber-900 border-amber-300'],
            'processing' => ['label' => __('front.success.status_processing'), 'class' => 'bg-sky-100 text-sky-900 border-sky-300'],
            'delivering' => ['label' => __('front.success.status_delivering', ['area' => $deliveryArea]), 'class' => 'bg-indigo-100 text-indigo-900 border-indigo-300'],
            'completed' => ['label' => __('front.success.status_completed'), 'class' => 'bg-emerald-100 text-emerald-900 border-emerald-300'],
            'cancelled' => ['label' => __('front.success.status_cancelled'), 'class' => 'bg-red-100 text-red-900 border-red-300'],
        ];
        $currentStatus = $statusLabels[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-cream-200 text-[#3D220F] border-cream-300'];

        $waMessage = __('front.success.wa_message', [
            'brand' => $setting->brand_name,
            'code' => $order->booking_trx_id,
            'name' => $order->name,
            'city' => $order->city,
            'method' => strtoupper($order->payment_method),
            'total' => 'Rp ' . number_format($order->grand_total_amount, 0, ',', '.'),
        ]);
    @endphp

    <section class="py-8 sm:py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Kartu Header Sukses & Kode Transaksi -->
            <div class="p-6 sm:p-8 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-lg text-center space-y-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 mx-auto flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <div class="space-y-1">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border {{ $currentStatus['class'] }}">
                        {{ $currentStatus['label'] }}
                    </span>
                    <h1 data-reveal-words="load" class="text-2xl sm:text-3xl font-extrabold text-[#3D220F] pt-1">
                        {{ __('front.success.title') }}
                    </h1>
                    <p class="text-xs sm:text-sm text-brand-700 max-w-lg mx-auto">
                        {!! __('front.success.subtitle', ['city' => e($order->city)]) !!}
                    </p>
                </div>

                <div class="max-w-sm mx-auto p-4 rounded-2xl bg-cream-100 border border-cream-300 flex items-center justify-between gap-3">
                    <div class="text-left">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-brand-600">{{ __('front.success.code_label') }}</span>
                        <span id="trxCodeText" class="text-xl sm:text-2xl font-extrabold tracking-wide text-[#3D220F]">
                            {{ $order->booking_trx_id }}
                        </span>
                    </div>

                    <button type="button"
                            onclick="copyTrxCode()"
                            id="copyBtn"
                            class="px-3.5 py-2 rounded-xl bg-[#3D220F] hover:bg-brand-700 text-cream-50 text-xs font-bold transition shrink-0">
                        {{ __('front.success.copy_btn') }}
                    </button>
                </div>
            </div>

            <!-- Kartu Rincian Struk Pesanan -->
            <div class="p-6 sm:p-8 rounded-3xl bg-cream-50 border border-cream-300 text-[#3D220F] shadow-lg space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-cream-200 pb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-[#3D220F]">{{ __('front.success.details_title') }}</h2>
                        <p class="text-xs text-brand-600">{{ __('front.success.created_at', ['date' => $order->created_at->format('d M Y, H:i')]) }}</p>
                    </div>

                    <span class="inline-flex items-center self-start sm:self-auto px-3 py-1 rounded-full text-xs font-bold {{ $order->is_paid ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                        {{ $order->is_paid ? __('front.success.paid') : ($order->payment_method === 'cod' ? __('front.success.cod_unpaid') : __('front.success.awaiting_verify')) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm bg-white p-4 rounded-2xl border border-cream-200">
                    <div class="space-y-1">
                        <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.success.recipient_contact') }}</span>
                        <p class="font-bold text-[#3D220F]">{{ $order->name }}</p>
                        <p class="text-brand-700">{{ $order->phone }}</p>
                    </div>

                    <div class="space-y-1">
                        <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.success.payment_method') }}</span>
                        <p class="font-bold text-[#3D220F]">
                            {{ $order->payment_method === 'cod' ? __('front.success.cod_method') : __('front.success.transfer_method') }}
                        </p>
                        <p class="text-brand-700">{{ __('front.success.checkout_currency', ['currency' => $order->currency]) }}</p>
                    </div>

                    <div class="sm:col-span-2 space-y-1 pt-2 border-t border-cream-200">
                        <span class="block text-[11px] font-bold uppercase text-brand-600">{{ __('front.success.delivery_address', ['city' => $order->city]) }}</span>
                        <p class="text-[#3D220F] leading-relaxed">{{ $order->address }}</p>
                        @if(!empty($order->notes))
                            <p class="text-xs text-brand-700 italic pt-1">{{ __('front.success.notes_label', ['notes' => $order->notes]) }}</p>
                        @endif
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-brand-600">{{ __('front.success.items_heading') }}</h3>

                    <div class="divide-y divide-cream-200 border border-cream-200 rounded-2xl overflow-hidden">
                        @foreach($order->orderItems as $item)
                            @php
                                $variantName = $item->productVariant?->name ?? __('front.success.fallback_variant');
                                $weightGram = $item->productVariant?->weight_gram ?? 0;
                                $weightLabel = $weightGram >= 1000 ? ($weightGram / 1000) . ' Kg' : $weightGram . ' gr';
                            @endphp
                            <div class="p-3.5 sm:p-4 bg-white flex items-center justify-between gap-3 text-xs sm:text-sm">
                                <div class="min-w-0">
                                    <p class="font-bold text-[#3D220F] truncate">{{ $variantName }}</p>
                                    <p class="text-xs text-brand-700">
                                        {{ __('front.success.item_qty_label', ['qty' => $item->quantity, 'weight' => $weightLabel]) }} &times; {{ $formatPrice($item->price) }}
                                    </p>
                                </div>
                                <span class="font-extrabold text-[#3D220F] shrink-0">
                                    {{ $formatPrice($item->sub_total_amount) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-cream-200 flex items-baseline justify-between">
                    <span class="text-sm font-extrabold text-[#3D220F]">{{ __('front.success.total_payment') }}</span>
                    <div class="text-right">
                        <span class="block text-xl sm:text-2xl font-extrabold text-[#3D220F]">
                            {{ $formatPrice($order->grand_total_amount) }}
                        </span>
                        @if($currency === 'USD' || $order->currency === 'USD')
                            <span class="block text-xs text-brand-600">
                                {{ __('front.success.idr_nominal', ['amount' => 'Rp ' . number_format($order->grand_total_amount, 0, ',', '.')]) }}
                            </span>
                        @endif
                    </div>
                </div>

                @if(!empty($order->proof))
                    <div class="p-4 rounded-2xl bg-cream-100 border border-cream-300 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold text-[#3D220F]">{{ __('front.success.proof_attached') }}</p>
                            <p class="text-[11px] text-brand-700">{{ __('front.success.proof_desc') }}</p>
                        </div>
                        <a href="{{ \App\Support\MediaStorage::url($order->proof) }}"
                           target="_blank"
                           rel="noopener"
                           class="px-3 py-1.5 rounded-xl bg-white hover:bg-cream-50 border border-cream-300 text-xs font-bold text-[#3D220F] shrink-0 transition">
                            {{ __('front.success.view_photo') }}
                        </a>
                    </div>
                @endif
            </div>

            <!-- Tombol Navigasi Aksi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waMessage) }}"
                   target="_blank"
                   rel="noopener"
                   class="sm:col-span-1 flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-sm transition">
                    <span>{{ __('front.success.wa_confirm_btn') }}</span>
                </a>

                <a href="{{ route('order.check', ['booking_trx_id' => $order->booking_trx_id]) }}"
                   class="sm:col-span-1 flex items-center justify-center py-3.5 px-4 rounded-xl bg-cream-100 hover:bg-white text-[#3D220F] text-xs sm:text-sm font-extrabold shadow-sm transition">
                    {{ __('front.success.track_btn') }}
                </a>

                <a href="{{ route('front.index') }}"
                   class="sm:col-span-1 flex items-center justify-center py-3.5 px-4 rounded-xl bg-[#4E2C14] hover:bg-[#5E3619] border border-cream-200/25 text-cream-50 text-xs sm:text-sm font-bold transition">
                    {{ __('front.success.home_btn') }}
                </a>
            </div>

        </div>
    </section>

    <script>
        function copyTrxCode() {
            const code = document.getElementById('trxCodeText')?.innerText?.trim();
            const btn = document.getElementById('copyBtn');
            if (!code) return;

            navigator.clipboard.writeText(code).then(() => {
                if (btn) {
                    const originalText = btn.innerText;
                    btn.innerText = @json(__('front.success.copied_btn'));
                    btn.classList.replace('bg-[#3D220F]', 'bg-emerald-600');
                    setTimeout(() => {
                        btn.innerText = originalText;
                        btn.classList.replace('bg-emerald-600', 'bg-[#3D220F]');
                    }, 2000);
                }
            });
        }
    </script>
@endsection

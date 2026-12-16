<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Daftar kecamatan resmi di Kota Banjarmasin yang dilayani pengantaran langsung.
     */
    private const BANJARMASIN_DISTRICTS = [
        'Banjarmasin Utara',
        'Banjarmasin Selatan',
        'Banjarmasin Tengah',
        'Banjarmasin Timur',
        'Banjarmasin Barat',
    ];

    private function syncLocale(): void
    {
        $locale = session('locale', 'id');
        app()->setLocale(in_array($locale, ['id', 'en'], true) ? $locale : 'id');
    }

    /**
     * Menambahkan varian kemasan (5 kg - 20 kg) ke dalam keranjang belanja (session).
     */
    public function addToCart(Request $request, $id): RedirectResponse
    {
        $this->syncLocale();
        $productVariant = ProductVariant::findOrFail($id);

        if (! $productVariant->is_active || $productVariant->stock < 1) {
            return redirect()->back()->with('error', __('front.messages.out_of_stock'));
        }

        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);

        $existingQty = isset($cart[$productVariant->id]) ? (int) $cart[$productVariant->id]['quantity'] : 0;
        $newQty = $existingQty + $quantity;

        if ($newQty > $productVariant->stock) {
            return redirect()->back()->with('error', __('front.messages.stock_remaining', ['name' => $productVariant->name, 'stock' => $productVariant->stock]));
        }

        $cart[$productVariant->id] = [
            'id' => $productVariant->id,
            'name' => $productVariant->name,
            'slug' => $productVariant->slug,
            'weight_gram' => $productVariant->weight_gram,
            'price' => (int) $productVariant->price,
            'thumbnail' => $productVariant->thumbnail,
            'shopee_url' => $productVariant->shopee_url,
            'quantity' => $newQty,
        ];

        session(['cart' => $cart]);

        return redirect()->back()->with('success', __('front.messages.added_to_cart', ['name' => $productVariant->name]));
    }

    /**
     * Memperbarui jumlah item di keranjang belanja.
     */
    public function updateCart(Request $request, $productVariant): RedirectResponse
    {
        $this->syncLocale();
        $variant = is_numeric($productVariant)
            ? ProductVariant::findOrFail($productVariant)
            : ProductVariant::where('slug', $productVariant)->firstOrFail();

        $cart = session('cart', []);

        if (! isset($cart[$variant->id])) {
            return redirect()->back();
        }

        $quantity = (int) $request->input('quantity', 1);

        if ($quantity <= 0) {
            unset($cart[$variant->id]);
            session(['cart' => $cart]);

            return redirect()->back()->with('success', __('front.messages.item_removed'));
        }

        if ($quantity > $variant->stock) {
            return redirect()->back()->with('error', __('front.messages.stock_max', ['name' => $variant->name, 'stock' => $variant->stock]));
        }

        $cart[$variant->id]['quantity'] = $quantity;
        session(['cart' => $cart]);

        return redirect()->back()->with('success', __('front.messages.cart_updated'));
    }

    /**
     * Menghapus satu varian kemasan dari keranjang belanja.
     */
    public function removeFromCart($productVariant): RedirectResponse
    {
        $this->syncLocale();
        $variant = is_numeric($productVariant)
            ? ProductVariant::find($productVariant)
            : ProductVariant::where('slug', $productVariant)->first();

        $variantId = $variant ? $variant->id : $productVariant;
        $cart = session('cart', []);

        if (isset($cart[$variantId])) {
            unset($cart[$variantId]);
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', __('front.messages.product_removed'));
    }

    /**
     * Menampilkan halaman form checkout khusus wilayah Kota Banjarmasin.
     */
    public function checkout(): View|RedirectResponse
    {
        $this->syncLocale();
        $data = $this->getCommonViewData();

        if (empty($data['cart'])) {
            return redirect()->route('front.index')
                ->with('error', __('front.messages.cart_empty_checkout'));
        }

        $districts = self::BANJARMASIN_DISTRICTS;

        return view('front.checkout', array_merge($data, compact('districts')));
    }

    /**
     * Memvalidasi area Banjarmasin dan menyimpan transaksi ke tabel orders & order_items.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->syncLocale();
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('front.index')
                ->with('error', __('front.messages.cart_empty_store'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', Rule::in(self::BANJARMASIN_DISTRICTS)],
            'address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(['cod', 'transfer'])],
            'proof' => ['nullable', 'required_if:payment_method,transfer', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'city.in' => __('front.messages.city_invalid'),
            'proof.required_if' => __('front.messages.proof_required'),
        ]);

        $commonData = $this->getCommonViewData();
        $proofPath = null;

        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('proofs', MediaStorage::uploadDisk());
        }

        $order = DB::transaction(function () use ($validated, $cart, $commonData, $proofPath) {
            $grandTotalIdr = 0;
            $preparedItems = [];

            foreach ($cart as $variantId => $item) {
                $variant = ProductVariant::lockForUpdate()->find($variantId);

                if (! $variant || ! $variant->is_active || $variant->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => __('front.messages.stock_insufficient', ['name' => $item['name']]),
                    ]);
                }

                $subTotal = $variant->price * $item['quantity'];
                $grandTotalIdr += $subTotal;

                $preparedItems[] = [
                    'variant' => $variant,
                    'quantity' => (int) $item['quantity'],
                    'price' => (int) $variant->price,
                    'sub_total_amount' => (int) $subTotal,
                ];
            }

            $newOrder = Order::create([
                'booking_trx_id' => Order::generateUniqueTrxId(),
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'city' => $validated['city'],
                'address' => $validated['address'],
                'proof' => $proofPath,
                'payment_method' => $validated['payment_method'],
                'currency' => $commonData['currency'],
                'exchange_rate' => $commonData['usdRate'],
                'grand_total_amount' => $grandTotalIdr,
                'is_paid' => false,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $prepared) {
                OrderItem::create([
                    'order_id' => $newOrder->id,
                    'product_variant_id' => $prepared['variant']->id,
                    'quantity' => $prepared['quantity'],
                    'price' => $prepared['price'],
                    'sub_total_amount' => $prepared['sub_total_amount'],
                ]);

                $prepared['variant']->decrement('stock', $prepared['quantity']);
            }

            return $newOrder;
        });

        session()->forget('cart');

        return redirect()->route('order.success', $order->booking_trx_id)
            ->with('success', __('front.messages.order_created'));
    }

    /**
     * Menampilkan halaman struk & konfirmasi setelah pesanan berhasil dibuat.
     */
    public function success(string $bookingTrxId): View
    {
        $this->syncLocale();
        $order = Order::with('orderItems.productVariant')
            ->where('booking_trx_id', $bookingTrxId)
            ->firstOrFail();

        return view('front.success', array_merge($this->getCommonViewData(), compact('order')));
    }

    /**
     * Menampilkan form pelacakan status pesanan.
     */
    public function checkOrderForm(): View
    {
        $this->syncLocale();

        return view('front.check-order', array_merge($this->getCommonViewData(), ['order' => null]));
    }

    /**
     * Mencari data pesanan berdasarkan kode transaksi (DPxxxx) dan nomor WhatsApp pembeli.
     */
    public function checkOrderResult(Request $request): View|RedirectResponse
    {
        $this->syncLocale();
        $validated = $request->validate([
            'booking_trx_id' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $order = Order::with('orderItems.productVariant')
            ->where('booking_trx_id', strtoupper(trim($validated['booking_trx_id'])))
            ->where('phone', trim($validated['phone']))
            ->first();

        if (! $order) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'booking_trx_id' => __('front.messages.order_not_found'),
                ]);
        }

        return view('front.check-order', array_merge($this->getCommonViewData(), compact('order')));
    }

    /**
     * Mengambil data umum (pengaturan toko, kurs mata uang, dan ringkasan keranjang) untuk view.
     */
    private function getCommonViewData(): array
    {
        $setting = SiteSetting::first() ?? new SiteSetting([
            'brand_name' => 'Dedak Padi Bekatul',
            'usd_rate' => 16000,
            'delivery_area' => 'Banjarmasin',
            'shopee_url' => 'https://shopee.co.id',
            'phone' => '083155825152',
            'email' => 'nusareach@gmail.com',
            'instagram' => 'nusareach',
            'address' => 'Barito Kuala, Kalimantan Selatan',
        ]);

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
}

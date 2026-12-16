<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Multi-Page
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/katalog', [FrontController::class, 'catalog'])->name('front.catalog');
Route::get('/spesifikasi', [FrontController::class, 'specs'])->name('front.specs');

// 1. Ganti Mata Uang (IDR / USD) & Bahasa (ID / EN)
Route::get('/currency/{currency}', [FrontController::class, 'switchCurrency'])->name('front.currency');
Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }

    return back();
})->name('front.locale');

// 2. Keranjang Belanja (Session)
Route::prefix('cart')->name('cart.')->group(function () {
    Route::post('/add/{id}', [OrderController::class, 'addToCart'])->name('add');
    Route::patch('/update/{productVariant}', [OrderController::class, 'updateCart'])->name('update');
    Route::delete('/remove/{productVariant}', [OrderController::class, 'removeFromCart'])->name('remove');
});

// 3. Checkout Khusus Wilayah Banjarmasin & Cek Status Pesanan
Route::get('/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
Route::post('/checkout', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/success/{bookingTrxId}', [OrderController::class, 'success'])->name('order.success');

Route::get('/check-order', [OrderController::class, 'checkOrderForm'])->name('order.check');
Route::post('/check-order', [OrderController::class, 'checkOrderResult'])->name('order.check.result');

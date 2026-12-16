<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Support\MediaStorage;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Item Kemasan & Total')
                        ->schema([
                            Repeater::make('orderItems')
                                ->label('Daftar Kemasan yang Dipesan')
                                ->relationship('orderItems')
                                ->live()
                                ->afterStateUpdated(function (?array $state, Set $set) {
                                    $grandTotal = collect($state ?? [])->sum(
                                        fn ($item) => (int) ($item['sub_total_amount'] ?? 0)
                                    );
                                    $set('grand_total_amount', $grandTotal);
                                })
                                ->schema([
                                    Grid::make(4)
                                        ->schema([
                                            Select::make('product_variant_id')
                                                ->label('Varian Kemasan')
                                                ->relationship('productVariant', 'name')
                                                ->searchable()
                                                ->preload()
                                                ->required()
                                                ->live()
                                                ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                                    $variant = ProductVariant::find($state);
                                                    $price = $variant ? $variant->price : 0;
                                                    $qty = (int) ($get('quantity') ?: 1);
                                                    $subTotal = $price * $qty;

                                                    $set('price', $price);
                                                    $set('sub_total_amount', $subTotal);

                                                    $items = $get('../../orderItems') ?? [];
                                                    $grandTotal = collect($items)->sum(
                                                        fn ($item) => (int) ($item['sub_total_amount'] ?? 0)
                                                    );
                                                    $set('../../grand_total_amount', $grandTotal);
                                                }),

                                            TextInput::make('quantity')
                                                ->label('Jumlah')
                                                ->numeric()
                                                ->default(1)
                                                ->minValue(1)
                                                ->required()
                                                ->live()
                                                ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                                    $price = (int) ($get('price') ?? 0);
                                                    $qty = (int) ($state ?: 0);
                                                    $subTotal = $price * $qty;

                                                    $set('sub_total_amount', $subTotal);

                                                    $items = $get('../../orderItems') ?? [];
                                                    $grandTotal = collect($items)->sum(
                                                        fn ($item) => (int) ($item['sub_total_amount'] ?? 0)
                                                    );
                                                    $set('../../grand_total_amount', $grandTotal);
                                                }),

                                            TextInput::make('price')
                                                ->label('Harga Satuan')
                                                ->numeric()
                                                ->readOnly()
                                                ->prefix('IDR'),

                                            TextInput::make('sub_total_amount')
                                                ->label('Subtotal')
                                                ->numeric()
                                                ->readOnly()
                                                ->prefix('IDR'),
                                        ]),
                                ])
                                ->minItems(1)
                                ->required(),

                            Grid::make(3)
                                ->schema([
                                    Select::make('currency')
                                        ->label('Mata Uang Checkout')
                                        ->options([
                                            'IDR' => 'IDR (Rupiah)',
                                            'USD' => 'USD (Dolar AS)',
                                        ])
                                        ->default('IDR')
                                        ->required(),

                                    TextInput::make('exchange_rate')
                                        ->label('Kurs USD Saat Transaksi')
                                        ->numeric()
                                        ->default(16000)
                                        ->prefix('IDR')
                                        ->required(),

                                    TextInput::make('grand_total_amount')
                                        ->label('Total Tagihan (IDR)')
                                        ->numeric()
                                        ->readOnly()
                                        ->prefix('IDR')
                                        ->required(),
                                ]),
                        ]),

                    Step::make('Data Penerima (Banjarmasin)')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama Pembeli')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('phone')
                                        ->label('Nomor WhatsApp')
                                        ->required()
                                        ->maxLength(20),

                                    Select::make('city')
                                        ->label('Wilayah Pengantaran (Banjarmasin)')
                                        ->options([
                                            'Banjarmasin Utara' => 'Banjarmasin Utara',
                                            'Banjarmasin Selatan' => 'Banjarmasin Selatan',
                                            'Banjarmasin Tengah' => 'Banjarmasin Tengah',
                                            'Banjarmasin Timur' => 'Banjarmasin Timur',
                                            'Banjarmasin Barat' => 'Banjarmasin Barat',
                                        ])
                                        ->required(),

                                    Textarea::make('notes')
                                        ->label('Catatan Pengantaran (Opsional)')
                                        ->rows(2),

                                    Textarea::make('address')
                                        ->label('Alamat Lengkap Pengantaran')
                                        ->rows(4)
                                        ->columnSpanFull()
                                        ->required(),
                                ]),
                        ]),

                    Step::make('Pembayaran & Status')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('booking_trx_id')
                                        ->label('Kode Pesanan')
                                        ->default(fn () => Order::generateUniqueTrxId())
                                        ->required()
                                        ->maxLength(255),

                                    Select::make('payment_method')
                                        ->label('Metode Pembayaran')
                                        ->options([
                                            'cod' => 'COD (Bayar di Tempat)',
                                            'transfer' => 'Transfer Bank / QRIS',
                                        ])
                                        ->default('cod')
                                        ->required(),

                                    ToggleButtons::make('is_paid')
                                        ->label('Apakah sudah membayar?')
                                        ->boolean()
                                        ->grouped()
                                        ->default(false)
                                        ->icons([
                                            true => 'heroicon-o-check-circle',
                                            false => 'heroicon-o-x-circle',
                                        ])
                                        ->required(),

                                    Select::make('status')
                                        ->label('Status Pengantaran')
                                        ->options([
                                            'pending' => 'Menunggu Konfirmasi',
                                            'processing' => 'Sedang Diproses',
                                            'delivering' => 'Sedang Diantar (Banjarmasin)',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                        ])
                                        ->default('pending')
                                        ->required(),

                                    FileUpload::make('proof')
                                        ->label('Bukti Pembayaran (Jika Transfer)')
                                        ->image()
                                        ->disk(fn () => MediaStorage::uploadDisk())
                                        ->visibility('public')
                                        ->directory('proofs')
                                        ->columnSpanFull(),
                                ]),
                        ]),
                ])
                ->columnSpanFull()
                ->columns(1)
                ->skippable(),
            ]);
    }
}

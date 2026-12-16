<?php

namespace App\Filament\Resources\ProductVariants\Schemas;

use App\Support\MediaStorage;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class ProductVariantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Fieldset::make('Detail Kemasan Produk')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kemasan')
                            ->placeholder('Contoh: Bekatul Karung Peternak 25 Kg')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('weight_gram')
                            ->label('Berat Kemasan')
                            ->required()
                            ->numeric()
                            ->suffix('gram'),

                        TextInput::make('price')
                            ->label('Harga Dasar (IDR)')
                            ->required()
                            ->numeric()
                            ->prefix('IDR'),

                        TextInput::make('stock')
                            ->label('Stok Tersedia')
                            ->required()
                            ->numeric()
                            ->prefix('Qty'),

                        FileUpload::make('thumbnail')
                            ->label('Foto Kemasan Produk')
                            ->image()
                            ->fetchFileInformation(false)
                            ->disk(fn () => MediaStorage::uploadDisk())
                            ->visibility('public')
                            ->directory('products')
                            ->required(),

                        FileUpload::make('gallery')
                            ->label('Foto Tambahan Kemasan')
                            ->multiple()
                            ->appendFiles()
                            ->image()
                            ->fetchFileInformation(false)
                            ->disk(fn () => MediaStorage::uploadDisk())
                            ->visibility('public')
                            ->directory('products/gallery')
                            ->maxFiles(5)
                            ->reorderable()
                            ->panelLayout('grid')
                            ->helperText('Gunakan tombol Add to photos untuk menambahkan foto baru tanpa menghapus foto lama.'),

                        Textarea::make('about')
                            ->label('Deskripsi & Peruntukan Ternak')
                            ->rows(4)
                            ->required(),
                    ]),

                Fieldset::make('Pengaturan Tampil & Shopee')
                    ->schema([
                        TextInput::make('shopee_url')
                            ->label('Link Produk Shopee (Untuk Luar Banjarmasin)')
                            ->placeholder('https://shopee.co.id/...')
                            ->url()
                            ->maxLength(255),

                        ToggleButtons::make('is_active')
                            ->label('Tampilkan di Katalog?')
                            ->boolean()
                            ->grouped()
                            ->default(true)
                            ->icons([
                                true => 'heroicon-o-check-circle',
                                false => 'heroicon-o-x-circle',
                            ])
                            ->required(),
                    ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use App\Support\MediaStorage;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Fieldset::make('Identitas Website & Hero Section')
                    ->schema([
                        TextInput::make('brand_name')
                            ->label('Nama Brand / Produk')
                            ->default('Dedak Padi Bekatul')
                            ->required()
                            ->maxLength(255),

                        FileUpload::make('web_logo')
                            ->label('Logo Website Minimalis (Berbeda dari Logo Kemasan)')
                            ->image()
                            ->disk(fn () => MediaStorage::uploadDisk())
                            ->visibility('public')
                            ->directory('settings'),

                        TextInput::make('hero_title')
                            ->label('Judul Utama (Hero)')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('hero_subtitle')
                            ->label('Subjudul Penawaran (Hero)')
                            ->rows(3),

                        FileUpload::make('hero_thumbnail')
                            ->label('Foto Kemasan Utama di Hero')
                            ->image()
                            ->disk(fn () => MediaStorage::uploadDisk())
                            ->visibility('public')
                            ->directory('settings'),
                    ]),

                Fieldset::make('Pengaturan Kurs & Pengantaran')
                    ->schema([
                        TextInput::make('usd_rate')
                            ->label('Nilai Kurs 1 USD ke IDR')
                            ->numeric()
                            ->default(16000)
                            ->prefix('IDR')
                            ->required(),

                        TextInput::make('delivery_area')
                            ->label('Cakupan Pengantaran Langsung')
                            ->default('Banjarmasin')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('shopee_url')
                            ->label('Link Toko Resmi Shopee (Untuk Luar Banjarmasin)')
                            ->url()
                            ->maxLength(255),
                    ]),

                Fieldset::make('Kontak Resmi Usaha')
                    ->schema([
                        TextInput::make('phone')
                            ->label('Nomor WhatsApp Admin')
                            ->default('083155825152')
                            ->required()
                            ->maxLength(20),

                        TextInput::make('email')
                            ->label('Alamat Surel')
                            ->email()
                            ->default('nusareach@gmail.com')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('instagram')
                            ->label('Username Instagram')
                            ->default('nusareach')
                            ->prefix('@')
                            ->maxLength(255),

                        Textarea::make('address')
                            ->label('Alamat Usaha')
                            ->default('Barito Kuala, Kalimantan Selatan')
                            ->rows(2),
                    ]),
            ]);
    }
}

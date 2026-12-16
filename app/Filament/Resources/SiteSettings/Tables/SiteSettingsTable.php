<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use App\Support\MediaStorage;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('web_logo')
                    ->label('Logo Web')
                    ->disk(fn (?string $state) => MediaStorage::disk($state)),

                TextColumn::make('brand_name')
                    ->label('Nama Brand'),

                TextColumn::make('usd_rate')
                    ->label('Kurs 1 USD')
                    ->money('IDR', decimalPlaces: 0),

                TextColumn::make('delivery_area')
                    ->label('Wilayah Antar'),

                TextColumn::make('phone')
                    ->label('WhatsApp'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\ProductVariants\Tables;

use App\Support\MediaStorage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProductVariantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->disk(fn (?string $state) => MediaStorage::disk($state))
                    ->checkFileExistence(false)
                    ->label('Foto'),

                TextColumn::make('name')
                    ->label('Nama Kemasan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('weight_gram')
                    ->label('Berat')
                    ->formatStateUsing(fn ($state) => ($state >= 1000 ? ($state / 1000) . ' Kg' : $state . ' gr'))
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Harga (IDR)')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),

                TextColumn::make('stock')
                    ->label('Stok')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}

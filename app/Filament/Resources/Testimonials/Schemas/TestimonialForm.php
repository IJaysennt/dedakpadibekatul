<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Pelanggan')
                    ->placeholder('Contoh: H. Rahman')
                    ->required()
                    ->maxLength(255),

                TextInput::make('role')
                    ->label('Keterangan Usaha & Domisili')
                    ->placeholder('Contoh: Peternak Itik · Banjarmasin Utara')
                    ->maxLength(255),

                Textarea::make('message')
                    ->label('Isi Testimoni')
                    ->rows(4)
                    ->required(),

                Select::make('rating')
                    ->label('Rating Bintang')
                    ->options([
                        5 => '⭐⭐⭐⭐⭐ (5 Bintang)',
                        4 => '⭐⭐⭐⭐ (4 Bintang)',
                        3 => '⭐⭐⭐ (3 Bintang)',
                        2 => '⭐⭐ (2 Bintang)',
                        1 => '⭐ (1 Bintang)',
                    ])
                    ->default(5)
                    ->required(),

                ToggleButtons::make('is_active')
                    ->label('Tampilkan di Landing Page?')
                    ->boolean()
                    ->grouped()
                    ->default(true)
                    ->required(),
            ]);
    }
}

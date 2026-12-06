<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
{
    return $schema
        ->components([
            TextInput::make('name')
                ->label('Nama layanan')
                ->required()
                ->maxLength(255),

            Textarea::make('description')
                ->label('Deskripsi')
                ->rows(3)
                ->columnSpanFull(),

            TextInput::make('price')
                ->label('Harga')
                ->required()
                ->numeric()
                ->minValue(0)
                ->prefix('Rp'),

            TextInput::make('duration_minutes')
                ->label('Durasi')
                ->required()
                ->numeric()
                ->minValue(5)
                ->suffix('menit'),

            Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ]);
}
}

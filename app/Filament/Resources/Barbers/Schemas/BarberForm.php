<?php

namespace App\Filament\Resources\Barbers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BarberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('branch_id')
                    ->label('Cabang')
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('name')
                    ->label('Nama barber')
                    ->required()
                    ->maxLength(255),

                TextInput::make('specialty')
                    ->label('Spesialisasi')
                    ->placeholder('Contoh: Fade & Taper')
                    ->maxLength(255),

                TextInput::make('rating')
                    ->label('Rating')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(5)
                    ->step(0.1)
                    ->default(0)
                    ->helperText('Sementara diisi manual. Nanti dihitung dari ulasan.'),

                TimePicker::make('start_time')
                    ->label('Jam mulai kerja')
                    ->seconds(false)
                    ->required(),

                TimePicker::make('end_time')
                    ->label('Jam selesai kerja')
                    ->seconds(false)
                    ->required()
                    ->after('start_time'),

                FileUpload::make('photo')
                    ->label('Foto')
                    ->image()
                    ->disk('public_root')
                    ->directory('images/barbers')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
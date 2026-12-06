<?php

namespace App\Filament\Resources\Branches\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama cabang')
                    ->required()
                    ->maxLength(255),

                TextInput::make('city')
                    ->label('Kota')
                    ->required()
                    ->maxLength(255),

                Textarea::make('address')
                    ->label('Alamat')
                    ->required()
                    ->rows(3)
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('phone')
                    ->label('Telepon')
                    ->tel()
                    ->required()
                    ->maxLength(30),

                TimePicker::make('open_time')
                    ->label('Jam buka')
                    ->seconds(false)
                    ->required(),

                TimePicker::make('close_time')
                    ->label('Jam tutup')
                    ->seconds(false)
                    ->required()
                    ->after('open_time'),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
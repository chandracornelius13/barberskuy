<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Models\Reservation;
use App\Models\Service;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('type')
                    ->label('Tipe reservasi')
                    ->options(Reservation::TYPE_LABELS)
                    ->default(Reservation::TYPE_ONLINE)
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options(Reservation::STATUS_LABELS)
                    ->default(Reservation::STATUS_PENDING)
                    ->required(),

                Select::make('payment_option')
                    ->label('Metode pembayaran')
                    ->options(Reservation::PAYMENT_OPTION_LABELS)
                    ->default(Reservation::PAY_CASH)
                    ->required(),    

                Select::make('branch_id')
                    ->label('Cabang')
                    ->relationship('branch', 'name', fn ($query) => $query->where('is_active', true))
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('barber_id', null))
                    ->default(fn () => auth()->user()?->isAdmin() ? auth()->user()->branch_id : null)
                    ->disabled(fn () => auth()->user()?->isAdmin() ?? false)
                    ->dehydrated()
                    ->required(),

                Select::make('barber_id')
                    ->label('Barber')
                    ->relationship('barber', 'name', fn ($query, Get $get) => $query
                        ->where('branch_id', $get('branch_id'))
                        ->where('is_active', true))
                    ->searchable()
                    ->preload()
                    ->disabled(fn (Get $get) => blank($get('branch_id')))
                    ->helperText('Pilih cabang dulu.')
                    ->required(),

                Select::make('customer_id')
                    ->label('Akun pelanggan')
                    ->relationship('customer', 'name', fn ($query) => $query->where('role', User::ROLE_CUSTOMER))
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(fn ($state, Set $set) => $set('customer_name', User::find($state)?->name))
                    ->helperText('Kosongkan untuk pelanggan walk-in tanpa akun.'),

                TextInput::make('customer_name')
                    ->label('Nama pelanggan')
                    ->required()
                    ->maxLength(255),

                DatePicker::make('reservation_date')
                    ->label('Tanggal')
                    ->required(),

                TimePicker::make('start_time')
                    ->label('Jam mulai')
                    ->seconds(false)
                    ->required(),

                Repeater::make('details')
                    ->label('Layanan yang dipesan')
                    ->relationship()
                    ->schema([
                        Select::make('service_id')
                            ->label('Layanan')
                            ->relationship('service', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set) => $set('price', Service::find($state)?->price))
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->required(),

                        TextInput::make('price')
                            ->label('Harga')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->required(),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->minItems(1)
                    ->addActionLabel('Tambah layanan')
                    ->columnSpanFull(),

                // Hanya tampil saat mengubah, nilainya dihitung otomatis oleh model.
                TextInput::make('total_price')
                    ->label('Total harga')
                    ->prefix('Rp')
                    ->disabled()
                    ->dehydrated(false)
                    ->visibleOn('edit'),

                TimePicker::make('end_time')
                    ->label('Perkiraan selesai')
                    ->seconds(false)
                    ->disabled()
                    ->dehydrated(false)
                    ->visibleOn('edit'),
            ]);
    }
}
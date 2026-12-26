<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Models\Reservation;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReservationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('customer_name')
                    ->label('Pelanggan'),

                TextEntry::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Reservation::TYPE_LABELS[$state] ?? $state)
                    ->color(fn (string $state) => $state === Reservation::TYPE_ONLINE ? 'info' : 'gray'),

                TextEntry::make('branch.name')
                    ->label('Cabang'),

                TextEntry::make('barber.name')
                    ->label('Barber'),

                TextEntry::make('reservation_date')
                    ->label('Tanggal')
                    ->date('d M Y'),

                TextEntry::make('start_time')
                    ->label('Jam mulai')
                    ->time('H:i'),

                TextEntry::make('end_time')
                    ->label('Perkiraan selesai')
                    ->time('H:i'),

                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Reservation::STATUS_LABELS[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        Reservation::STATUS_PENDING => 'warning',
                        Reservation::STATUS_CONFIRMED => 'info',
                        Reservation::STATUS_COMPLETED => 'success',
                        Reservation::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    }),

                TextEntry::make('payment_option')
                    ->label('Metode pembayaran')
                    ->formatStateUsing(fn ($state) => Reservation::PAYMENT_OPTION_LABELS[$state] ?? $state),    

                TextEntry::make('total_price')
                    ->label('Total harga')
                    ->money('IDR', locale: 'id', decimalPlaces: 0),

                RepeatableEntry::make('details')
                    ->label('Layanan yang dipesan')
                    ->schema([
                        TextEntry::make('service.name')
                            ->label('Layanan'),

                        TextEntry::make('price')
                            ->label('Harga')
                            ->money('IDR', locale: 'id', decimalPlaces: 0),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
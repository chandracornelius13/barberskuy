<?php

namespace App\Filament\Resources\Reservations\Tables;

use App\Models\Reservation;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reservation_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('start_time')
                    ->label('Jam')
                    ->time('H:i'),

                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable(),

                TextColumn::make('branch.name')
                    ->label('Cabang')
                    ->sortable(),

                TextColumn::make('barber.name')
                    ->label('Barber'),

                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Reservation::TYPE_LABELS[$state] ?? $state)
                    ->color(fn (string $state) => $state === Reservation::TYPE_ONLINE ? 'info' : 'gray'),

                TextColumn::make('status')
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

                TextColumn::make('payment_option')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Reservation::PAYMENT_OPTION_LABELS[$state] ?? $state),    

                TextColumn::make('total_price')
                    ->label('Total')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->sortable(),
            ])
            ->defaultSort('reservation_date', 'desc')
            ->emptyStateHeading('Belum ada reservasi')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Reservation::STATUS_LABELS),

                SelectFilter::make('branch_id')
                    ->label('Cabang')
                    ->relationship('branch', 'name'),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus yang dipilih'),
                ]),
            ]);
    }
}
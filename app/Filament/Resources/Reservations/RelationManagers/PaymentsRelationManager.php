<?php

namespace App\Filament\Resources\Reservations\RelationManagers;

use App\Models\Payment;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Pembayaran';

    // Supaya tombol tambah pembayaran juga muncul di halaman "Lihat".
    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('method')
                    ->label('Metode')
                    ->options(Payment::METHOD_LABELS)
                    ->required(),

                TextInput::make('amount')
                    ->label('Jumlah')
                    ->numeric()
                    ->minValue(1)
                    ->prefix('Rp')
                    ->required()
                    ->default(function () {
                        $reservation = $this->getOwnerRecord();
                        $paid = $reservation->payments()
                            ->where('status', Payment::STATUS_PAID)
                            ->sum('amount');

                        return max(0, $reservation->total_price - $paid);
                    })
                    ->helperText('Terisi otomatis dengan sisa yang belum dibayar.'),

                Select::make('status')
                    ->label('Status')
                    ->options(Payment::STATUS_LABELS)
                    ->default(Payment::STATUS_PAID)
                    ->required(),

                DateTimePicker::make('paid_at')
                    ->label('Waktu bayar')
                    ->seconds(false)
                    ->default(now()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('receipt_number')
            ->columns([
                TextColumn::make('receipt_number')
                    ->label('No. struk'),

                TextColumn::make('method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Payment::METHOD_LABELS[$state] ?? $state),

                TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR', locale: 'id', decimalPlaces: 0),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Payment::STATUS_LABELS[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        Payment::STATUS_PENDING => 'warning',
                        Payment::STATUS_PAID => 'success',
                        Payment::STATUS_FAILED => 'danger',
                        Payment::STATUS_REFUNDED => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('paid_at')
                    ->label('Waktu bayar')
                    ->dateTime('d M Y H:i'),

                TextColumn::make('processor.name')
                    ->label('Diproses oleh')
                    ->placeholder('-'),
            ])
            ->emptyStateHeading('Belum ada pembayaran')
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah pembayaran'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
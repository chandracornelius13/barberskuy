<?php

namespace App\Filament\Resources\Reservations;

use App\Filament\Resources\Reservations\Pages\CreateReservation;
use App\Filament\Resources\Reservations\Pages\EditReservation;
use App\Filament\Resources\Reservations\Pages\ListReservations;
use App\Filament\Resources\Reservations\Pages\ViewReservation;
use App\Filament\Resources\Reservations\Schemas\ReservationForm;
use App\Filament\Resources\Reservations\Schemas\ReservationInfolist;
use App\Filament\Resources\Reservations\Tables\ReservationsTable;
use App\Models\Reservation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use App\Filament\Resources\Reservations\RelationManagers\PaymentsRelationManager;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Service;
use Filament\Notifications\Notification;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Transaksi';
    
    protected static ?int $navigationSort = 1;
    
    protected static ?string $navigationLabel = 'Reservasi';
    
    protected static ?string $modelLabel = 'Reservasi';
    
    protected static ?string $pluralModelLabel = 'Reservasi';

    protected static ?string $recordTitleAttribute = 'customer_name';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();
    
        // Admin hanya melihat reservasi di cabangnya. Super admin melihat semuanya.
        if ($user?->isAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }
    
        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return ReservationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ReservationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReservationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReservations::route('/'),
            'create' => CreateReservation::route('/create'),
            'view' => ViewReservation::route('/{record}'),
            'edit' => EditReservation::route('/{record}/edit'),
        ];
    }

    /**
     * Dipanggil dari halaman tambah dan ubah. Mengembalikan false (dan menampilkan
     * notifikasi) kalau jadwalnya tidak bisa dipakai.
     */
    public static function slotIsFree(array $state, ?int $ignoreId = null): bool
    {
        // Reservasi yang dibatalkan tidak memakai slot, jadi tidak perlu dicek.
        if (($state['status'] ?? null) === Reservation::STATUS_CANCELLED) {
            return true;
        }
    
        $serviceIds = collect($state['details'] ?? [])->pluck('service_id')->filter();
        $minutes = (int) Service::whereIn('id', $serviceIds)->sum('duration_minutes');
    
        $problem = Reservation::slotProblem(
            (int) $state['barber_id'],
            (string) $state['reservation_date'],
            (string) $state['start_time'],
            $minutes,
            $ignoreId,
        );
    
        if ($problem) {
            Notification::make()
                ->title('Jadwal tidak tersedia')
                ->body($problem)
                ->danger()
                ->send();
    
            return false;
        }
    
        return true;
    }
}

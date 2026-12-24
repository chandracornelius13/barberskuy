<?php

namespace App\Filament\Resources\Reservations\Pages;

use App\Filament\Resources\Reservations\ReservationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    protected static ?string $title = 'Tambah Reservasi';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Admin selalu dipaksa memakai cabangnya sendiri, apa pun isi form.
        if (auth()->user()?->isAdmin()) {
        $data['branch_id'] = auth()->user()->branch_id;
    }

        // Diisi sementara; nilai sebenarnya dihitung setelah layanan tersimpan.
        $data['end_time'] = $data['start_time'];
        $data['total_price'] = 0;
    
        return $data;
    }
    
    protected function afterCreate(): void
    {
        $this->record->recalculate();
    }

    protected function beforeCreate(): void
    {
        if (! ReservationResource::slotIsFree($this->data)) {
            $this->halt();
        }
    }
}

<?php

namespace App\Filament\Resources\Reservations\Pages;

use App\Filament\Resources\Reservations\ReservationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditReservation extends EditRecord
{
    protected static string $resource = ReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected static ?string $title = 'Ubah Reservasi';

    protected function afterSave(): void
    {
        $this->record->recalculate();
    }

    protected function beforeSave(): void
    {
        if (! ReservationResource::slotIsFree($this->data, $this->record->id)) {
            $this->halt();
        }
    }
}

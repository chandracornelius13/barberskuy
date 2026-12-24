<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\User;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    protected static ?string $title = 'Tambah Akun Admin';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Peran dan pembuat tidak diambil dari form, supaya tidak bisa dimanipulasi.
        $data['role'] = User::ROLE_ADMIN;
        $data['created_by'] = auth()->id();
    
        return $data;
    }
}

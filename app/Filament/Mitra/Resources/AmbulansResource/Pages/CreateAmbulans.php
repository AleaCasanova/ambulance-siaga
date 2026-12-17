<?php

namespace App\Filament\Mitra\Resources\AmbulansResource\Pages;

use App\Filament\Mitra\Resources\AmbulansResource;
use App\Models\Mitra;
use Filament\Resources\Pages\CreateRecord;

class CreateAmbulans extends CreateRecord
{
    protected static string $resource = AmbulansResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['mitra_id'] = Mitra::resolveForUser(auth()->user())?->id;

        return $data;
    }
}

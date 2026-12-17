<?php

namespace App\Filament\Mitra\Resources\AmbulansResource\Pages;

use App\Filament\Mitra\Resources\AmbulansResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAmbulans extends EditRecord
{
    protected static string $resource = AmbulansResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['mitra_id'] = $this->record->mitra_id;

        return $data;
    }
}

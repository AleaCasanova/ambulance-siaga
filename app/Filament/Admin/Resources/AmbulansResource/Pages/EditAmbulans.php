<?php

namespace App\Filament\Admin\Resources\AmbulansResource\Pages;

use App\Filament\Admin\Resources\AmbulansResource;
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
}

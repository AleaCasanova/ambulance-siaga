<?php

namespace App\Filament\Admin\Resources\JadwalSupirResource\Pages;

use App\Filament\Admin\Resources\JadwalSupirResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJadwalSupir extends EditRecord
{
    protected static string $resource = JadwalSupirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Admin\Resources\JadwalSupirResource\Pages;

use App\Filament\Admin\Resources\JadwalSupirResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJadwalSupirs extends ListRecords
{
    protected static string $resource = JadwalSupirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

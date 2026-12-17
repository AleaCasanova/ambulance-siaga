<?php

namespace App\Filament\Mitra\Resources\AmbulansResource\Pages;

use App\Filament\Mitra\Resources\AmbulansResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAmbulans extends ListRecords
{
    protected static string $resource = AmbulansResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

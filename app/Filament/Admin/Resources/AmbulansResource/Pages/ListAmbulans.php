<?php

namespace App\Filament\Admin\Resources\AmbulansResource\Pages;

use App\Filament\Admin\Resources\AmbulansResource;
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

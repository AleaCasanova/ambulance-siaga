<?php

namespace App\Filament\Mitra\Resources\SupirResource\Pages;

use App\Filament\Mitra\Resources\SupirResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSupirs extends ListRecords
{
    protected static string $resource = SupirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

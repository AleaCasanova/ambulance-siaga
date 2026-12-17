<?php

namespace App\Filament\Admin\Resources\RatingResource\Pages;

use App\Filament\Admin\Resources\RatingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditRating extends EditRecord
{
    protected static string $resource = RatingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if (! empty(trim((string) ($data['admin_reply'] ?? ''))) && $data['admin_reply'] !== $record->admin_reply) {
            $data['replied_by'] = auth()->id();
            $data['replied_at'] = now();
        }

        $record->update($data);

        return $record;
    }
}

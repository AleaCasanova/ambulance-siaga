<?php

namespace App\Filament\Mitra\Resources\SupirResource\Pages;

use App\Filament\Mitra\Resources\SupirResource;
use App\Models\Supir;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class EditSupir extends EditRecord
{
    protected static string $resource = SupirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (Supir $record): void {
                    $record->user?->delete();
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->user;
        $data['name'] = $user?->name ?? '';
        $data['email'] = $user?->email ?? '';

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if ($record->user) {
            $userUpdate = [
                'name' => $data['name'],
                'phone' => $data['no_wa'] ?? null,
            ];

            if (filled($data['password'] ?? null)) {
                $userUpdate['password'] = Hash::make($data['password']);
            }

            $record->user->update($userUpdate);
        }

        $record->update([
            'no_wa' => $data['no_wa'] ?? null,
            'nomor_sim' => $data['nomor_sim'],
            'nomor_stnk' => $data['nomor_stnk'] ?? null,
            'plat_nomor' => $data['plat_nomor'] ?? null,
            'merk_kendaraan' => $data['merk_kendaraan'] ?? null,
            'status_online' => (bool) ($data['status_online'] ?? false),
        ]);

        return $record;
    }
}

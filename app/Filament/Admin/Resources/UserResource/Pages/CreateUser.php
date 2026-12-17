<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * @var array<string, mixed>
     */
    protected array $profileData = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->profileData = [
            'supir_data' => $data['supir_data'] ?? [],
            'mitra_data' => $data['mitra_data'] ?? [],
            'masyarakat_data' => $data['masyarakat_data'] ?? [],
        ];

        unset($data['supir_data'], $data['mitra_data'], $data['masyarakat_data']);
        $data['email_verified_at'] = now();

        return $data;
    }

    protected function afterCreate(): void
    {
        UserResource::syncRelationalProfile($this->record, $this->profileData);
    }
}

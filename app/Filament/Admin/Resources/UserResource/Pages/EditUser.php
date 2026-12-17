<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Models\User;
use App\Services\AdminNotificationService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    /**
     * @var array<string, mixed>
     */
    protected array $profileData = [];

    protected bool $wasInactive = false;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (): bool => $this->record->id === auth()->id())
                ->before(function (User $record): void {
                    $record->supir?->delete();
                    $record->mitra?->delete();
                    $record->masyarakat?->delete();
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->loadMissing(['supir', 'mitra', 'masyarakat']);

        if ($user->supir) {
            $data['supir_data'] = [
                'mitra_id' => $user->supir->mitra_id,
                'no_wa' => $user->supir->no_wa,
                'nik' => $user->supir->nik,
                'merk_kendaraan' => $user->supir->merk_kendaraan,
                'plat_nomor' => $user->supir->plat_nomor,
                'nomor_sim' => $user->supir->nomor_sim,
                'nomor_stnk' => $user->supir->nomor_stnk,
                'nomor_skck' => $user->supir->nomor_skck,
                'foto_ktp' => $user->supir->foto_ktp,
                'foto_sim' => $user->supir->foto_sim,
                'foto_stnk' => $user->supir->foto_stnk,
                'foto_skck' => $user->supir->foto_skck,
                'status_online' => (bool) $user->supir->status_online,
            ];
        }

        if ($user->mitra) {
            $data['mitra_data'] = [
                'nama_mitra' => $user->mitra->nama_mitra,
                'penanggung_jawab' => $user->mitra->penanggung_jawab,
                'nik_pj' => $user->mitra->nik_pj,
                'no_telp' => $user->mitra->no_telp,
                'alamat' => $user->mitra->alamat,
                'nomor_legalitas' => $user->mitra->nomor_legalitas,
                'merk_kendaraan' => $user->mitra->merk_kendaraan,
                'plat_nomor_unit' => $user->mitra->plat_nomor_unit,
                'foto_ktp_pj' => $user->mitra->foto_ktp_pj,
                'foto_legalitas' => $user->mitra->foto_legalitas,
                'foto_ambulans' => $user->mitra->foto_ambulans,
            ];
        }

        if ($user->masyarakat) {
            $data['masyarakat_data'] = [
                'nik' => $user->masyarakat->nik,
                'kontak_darurat' => $user->masyarakat->kontak_darurat,
                'tanggal_lahir' => $user->masyarakat->tanggal_lahir?->format('Y-m-d'),
                'jenis_kelamin' => $user->masyarakat->jenis_kelamin,
                'alamat' => $user->masyarakat->alamat,
            ];
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->wasInactive = ! (bool) $this->record->is_active;

        if ($this->record->id === auth()->id()) {
            $data['is_active'] = $this->record->is_active;
        }

        $this->profileData = [
            'supir_data' => $data['supir_data'] ?? [],
            'mitra_data' => $data['mitra_data'] ?? [],
            'masyarakat_data' => $data['masyarakat_data'] ?? [],
        ];

        unset($data['supir_data'], $data['mitra_data'], $data['masyarakat_data']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->refresh();

        UserResource::syncRelationalProfile($this->record, $this->profileData);

        if ($this->wasInactive && $this->record->is_active) {
            AdminNotificationService::notifyAccountActivated($this->record);
        }
    }
}

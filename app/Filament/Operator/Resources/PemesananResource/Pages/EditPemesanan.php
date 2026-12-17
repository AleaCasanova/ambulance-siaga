<?php

namespace App\Filament\Operator\Resources\PemesananResource\Pages;

use App\Filament\Operator\Resources\PemesananResource;
use App\Models\Pemesanan;
use App\Models\RumahSakit;
use App\Services\AuditLogService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPemesanan extends EditRecord
{
    protected static string $resource = PemesananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (Pemesanan $record): void {
                    if ($record->ambulans && $record->status !== 'selesai') {
                        $record->ambulans->update(['status' => 'Tersedia']);
                    }

                    AuditLogService::log('DELETE_ORDER', 'Pemesanan', "Menghapus pesanan ambulans #{$record->kode_order}", auth()->id());
                }),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if (! empty($data['rumah_sakit_id'])) {
            $rs = RumahSakit::find($data['rumah_sakit_id']);
            if ($rs) {
                $data['tujuan_lokasi'] = "{$rs->nama} ({$rs->alamat})";
                $data['tujuan_lat'] = (float) $rs->lat;
                $data['tujuan_lng'] = (float) $rs->lng;
            }
        }

        if (! empty($data['nik_pasien']) && ! empty($data['usia_pasien']) && ! empty($data['no_hp_kontak']) && ! empty($data['foto_ktp']) && ! empty($data['foto_kk'])) {
            $data['is_form_complete'] = true;
        }

        $record->update($data);

        AuditLogService::log('EDIT_ORDER', 'Pemesanan', "Memperbarui data Order #{$record->kode_order}", auth()->id());

        return $record;
    }
}

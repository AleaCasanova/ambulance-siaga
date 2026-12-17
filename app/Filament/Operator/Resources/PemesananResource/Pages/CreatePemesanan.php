<?php

namespace App\Filament\Operator\Resources\PemesananResource\Pages;

use App\Filament\Operator\Resources\PemesananResource;
use App\Models\RumahSakit;
use App\Services\PemesananService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePemesanan extends CreateRecord
{
    protected static string $resource = PemesananResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $rs = ! empty($data['rumah_sakit_id']) ? RumahSakit::find($data['rumah_sakit_id']) : null;

        if ($rs) {
            $data['tujuan_lokasi'] = "{$rs->nama} ({$rs->alamat})";
            $data['tujuan_lat'] = (float) $rs->lat;
            $data['tujuan_lng'] = (float) $rs->lng;
        }

        $prioritas = $data['prioritas'] ?? 'tinggi';
        $order = app(PemesananService::class)->createOrder($data, auth()->id());

        if ($order->prioritas !== $prioritas) {
            $order->update(['prioritas' => $prioritas]);
        }

        return $order;
    }
}

<?php

namespace App\Filament\Mitra\Resources\SupirResource\Pages;

use App\Filament\Mitra\Resources\SupirResource;
use App\Models\Mitra;
use App\Models\Role;
use App\Models\Supir;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateSupir extends CreateRecord
{
    protected static string $resource = SupirResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $mitra = Mitra::resolveForUser(auth()->user());
        $supirRole = Role::firstOrCreate(['name' => 'supir'], ['label' => 'Supir']);

        $newUser = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['no_wa'] ?? null,
            'role_id' => $supirRole->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return Supir::create([
            'user_id' => $newUser->id,
            'mitra_id' => $mitra?->id,
            'no_wa' => $data['no_wa'] ?? null,
            'nomor_sim' => $data['nomor_sim'],
            'nomor_stnk' => $data['nomor_stnk'] ?? null,
            'plat_nomor' => $data['plat_nomor'] ?? null,
            'merk_kendaraan' => $data['merk_kendaraan'] ?? null,
            'status_online' => (bool) ($data['status_online'] ?? true),
            'lokasi_terakhir_lat' => -7.7188,
            'lokasi_terakhir_lng' => 109.0159,
        ]);
    }
}

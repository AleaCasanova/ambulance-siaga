<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasiens';

    protected $fillable = [
        'user_id',
        'nik',
        'nama_pasien',
        'usia_pasien',
        'no_hp_kontak',
        'alamat',
        'riwayat_diagnosa',
        'foto_ktp',
        'foto_kk',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'pasien_id');
    }
}

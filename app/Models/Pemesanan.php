<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pemesanan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pemesanan';

    protected $fillable = [
        'kode_order',
        'user_id',
        'pasien_id',
        'tipe_pasien',
        'supir_id',
        'ambulans_id',
        'rumah_sakit_id',
        'dispatcher_id',
        'nama_pasien',
        'nik_pasien',
        'usia_pasien',
        'diagnosa_medis',
        'kondisi_pasien',
        'lokasi_jemput',
        'jemput_lat',
        'jemput_lng',
        'tujuan_lokasi',
        'tujuan_lat',
        'tujuan_lng',
        'tanggal_jemput',
        'jam_jemput',
        'jumlah_pendamping',
        'nama_pendamping',
        'hubungan_pendamping',
        'no_hp_pendamping',
        'no_hp_kontak',
        'keperluan_penggunaan',
        'status',
        'prioritas',
        'is_form_complete',
        'catatan_tambahan',
        'waktu_pesan',
        'waktu_respon',
        'waktu_jemput',
        'waktu_selesai',
        'photo_path',
        'photo_latitude',
        'photo_longitude',
        'photo_address',
        'photo_district',
        'photo_city',
        'photo_province',
        'photo_country',
        'photo_taken_at',
        'photo_accuracy',
        'foto_ktp',
        'foto_kk',
    ];

    protected function casts(): array
    {
        return [
            'jemput_lat' => 'decimal:8',
            'jemput_lng' => 'decimal:8',
            'tujuan_lat' => 'decimal:8',
            'tujuan_lng' => 'decimal:8',
            'tanggal_jemput' => 'date',
            'is_form_complete' => 'boolean',
            'waktu_pesan' => 'datetime',
            'waktu_respon' => 'datetime',
            'waktu_jemput' => 'datetime',
            'waktu_selesai' => 'datetime',
            'photo_latitude' => 'decimal:8',
            'photo_longitude' => 'decimal:8',
            'photo_accuracy' => 'decimal:2',
            'photo_taken_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function supir()
    {
        return $this->belongsTo(Supir::class, 'supir_id');
    }

    public function ambulans()
    {
        return $this->belongsTo(Ambulans::class, 'ambulans_id');
    }

    public function rumahSakit()
    {
        return $this->belongsTo(RumahSakit::class, 'rumah_sakit_id');
    }

    public function dispatcher()
    {
        return $this->belongsTo(User::class, 'dispatcher_id');
    }

    public function trackingGps()
    {
        return $this->hasMany(TrackingGps::class, 'pemesanan_id')->orderBy('recorded_at', 'desc');
    }

    public function latestTracking()
    {
        return $this->hasOne(TrackingGps::class, 'pemesanan_id')->latestOfMany('recorded_at');
    }

    public function statusPerjalanan()
    {
        return $this->hasMany(StatusPerjalanan::class, 'pemesanan_id')->orderBy('created_at', 'asc');
    }

    public function rating()
    {
        return $this->hasOne(Rating::class, 'pemesanan_id');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'pemesanan_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu Dispatcher',
            'menunggu_konfirmasi_supir' => 'Menunggu Konfirmasi Supir',
            'diproses' => 'Ambulans Ditugaskan',
            'menuju_lokasi' => 'Menuju Lokasi Jemput',
            'membawa_pasien' => 'Membawa Pasien ke RS',
            'selesai' => 'Selesai / Terlayani',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'amber',
            'menunggu_konfirmasi_supir' => 'orange',
            'diproses' => 'blue',
            'menuju_lokasi' => 'indigo',
            'membawa_pasien' => 'purple',
            'selesai' => 'emerald',
            'dibatalkan' => 'rose',
            default => 'slate',
        };
    }

    public function getPrioritasBadgeClassesAttribute(): string
    {
        return match ($this->prioritas) {
            'tinggi' => 'bg-red-50 text-red-700 border-red-200',
            'sedang' => 'bg-amber-50 text-amber-700 border-amber-200',
            'rendah' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }

    public function getPrioritasDotClassesAttribute(): string
    {
        return match ($this->prioritas) {
            'tinggi' => 'bg-red-600',
            'sedang' => 'bg-amber-500',
            'rendah' => 'bg-emerald-600',
            default => 'bg-slate-600',
        };
    }

    /**
     * Normalisasi path berkas pada disk public menjadi URL yang valid.
     */
    protected function resolvePublicDiskUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        $cleanPath = ltrim($path, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        return asset('storage/' . $cleanPath);
    }

    /**
     * URL foto bukti verifikasi / kondisi darurat
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->resolvePublicDiskUrl($this->photo_path);
    }

    /**
     * URL foto KTP pasien
     */
    public function getFotoKtpUrlAttribute(): ?string
    {
        return $this->resolvePublicDiskUrl($this->foto_ktp);
    }

    /**
     * URL foto Kartu Keluarga (KK) pasien
     */
    public function getFotoKkUrlAttribute(): ?string
    {
        return $this->resolvePublicDiskUrl($this->foto_kk);
    }

    /**
     * Scope pesanan yang data pasien / dokumennya (KTP & KK) belum dilengkapi.
     * Tetap mencakup pesanan berstatus 'selesai' agar bisa ditindaklanjuti untuk arsip layanan.
     */
    public function scopeIncompleteData($query)
    {
        return $query->where('status', '!=', 'dibatalkan')
            ->where(function ($q) {
                $q->where('is_form_complete', false)
                    ->orWhereNull('is_form_complete');
            })
            ->where(function ($q) {
                $q->whereNull('nik_pasien')
                    ->orWhere('nik_pasien', '')
                    ->orWhere('nik_pasien', '-')
                    ->orWhereNull('usia_pasien')
                    ->orWhere('usia_pasien', '')
                    ->orWhere('usia_pasien', '-')
                    ->orWhereNull('no_hp_kontak')
                    ->orWhere('no_hp_kontak', '')
                    ->orWhere('no_hp_kontak', '-')
                    ->orWhereNull('foto_ktp')
                    ->orWhere('foto_ktp', '')
                    ->orWhereNull('foto_kk')
                    ->orWhere('foto_kk', '');
            });
    }

    /**
     * Cek apakah pesanan membutuhkan pelengkapan formulir medis & dokumen (KTP/KK).
     * Berlaku baik saat perjalanan berlangsung maupun setelah perjalanan selesai.
     */
    public function needsFormCompletion(): bool
    {
        if ($this->status === 'dibatalkan') {
            return false;
        }
        if ($this->is_form_complete) {
            return false;
        }

        return empty($this->nik_pasien)
            || $this->nik_pasien === '-'
            || empty($this->usia_pasien)
            || $this->usia_pasien === '-'
            || empty($this->no_hp_kontak)
            || $this->no_hp_kontak === '-'
            || empty($this->foto_ktp)
            || empty($this->foto_kk)
            || $this->keperluan_penggunaan === 'IGD Darurat';
    }
}

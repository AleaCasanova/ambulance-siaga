<?php

namespace App\Livewire\Masyarakat;

use App\Models\Pasien;
use App\Models\Pemesanan;
use App\Models\RumahSakit;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class OrderComplete extends Component
{
    use WithFileUploads;

    public Pemesanan $order;

    // Opsi Pasien Rutin vs Baru
    public string $tipe_pasien = 'baru';
    public ?int $selected_pasien_id = null;
    public bool $simpan_ke_daftar_pasien = true;
    public bool $pasien_tanpa_identitas = false;

    // Data Pemohon / Pendamping
    public string $nama_pendamping = '';
    public string $hubungan_pendamping = 'Diri Sendiri';
    public string $no_hp_pendamping = '';

    // 1. DATA PASIEN & KONTAK PENDAMPING
    public string $nama_pasien = '';
    public string $nik_pasien = '';
    public string $usia_pasien = '';
    public string $no_hp_kontak = '';
    public int $jumlah_pendamping = 1;

    // Dokumen Kelengkapan (KTP & KK)
    public ?string $foto_ktp_existing = null;
    public ?string $foto_kk_existing = null;
    public $foto_ktp_upload = null;
    public $foto_kk_upload = null;

    // 2. KONDISI & KEPERLUAN AMBULANS
    public string $keperluan_penggunaan = 'Kontrol Rutin';
    public string $keperluan_lainnya = '';
    public string $diagnosa_medis = '';
    public string $kondisi_pasien = '';

    // 3. JADWAL & ALAMAT PENJEMPUTAN / PENGANTARAN
    public string $tanggal_jemput = '';
    public string $jam_jemput = '';
    public string $lokasi_jemput = '';
    public float $jemput_lat = 0.0;
    public float $jemput_lng = 0.0;
    public ?int $rumah_sakit_id = null;
    public string $tujuan_lokasi = '';
    public string $catatan_tambahan = '';

    protected function rules(): array
    {
        return [
            'nama_pasien' => 'required|string|max:100',
            'nik_pasien' => $this->pasien_tanpa_identitas ? 'nullable|string|max:30' : 'required|string|max:30',
            'usia_pasien' => 'required|string|max:30',
            'no_hp_kontak' => 'required|string|max:30',
            'jumlah_pendamping' => 'required|integer|min:1|max:10',
            'nama_pendamping' => 'required|string|max:120',
            'hubungan_pendamping' => 'required|string|max:60',
            'no_hp_pendamping' => 'required|string|max:30',
            'keperluan_penggunaan' => 'required|string|max:100',
            'diagnosa_medis' => 'nullable|string|max:255',
            'kondisi_pasien' => 'required|string|max:500',
            'tanggal_jemput' => 'required|date',
            'jam_jemput' => 'required|string|max:20',
            'lokasi_jemput' => 'required|string|max:255',
            'tujuan_lokasi' => 'required|string|max:255',
            'rumah_sakit_id' => 'nullable|exists:rumah_sakit,id',
            'catatan_tambahan' => 'nullable|string|max:500',
            'foto_ktp_upload' => ($this->foto_ktp_existing ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,webp|max:5120',
            'foto_kk_upload' => ($this->foto_kk_existing ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];
    }

    protected $messages = [
        'foto_ktp_upload.required' => 'Foto KTP Pasien wajib diunggah untuk kelengkapan data.',
        'foto_ktp_upload.image' => 'Foto KTP harus berupa file gambar (JPG/PNG/WEBP).',
        'foto_ktp_upload.max' => 'Ukuran Foto KTP maksimal 5 MB.',
        'foto_kk_upload.required' => 'Foto Kartu Keluarga (KK) wajib diunggah untuk kelengkapan data.',
        'foto_kk_upload.image' => 'Foto KK harus berupa file gambar (JPG/PNG/WEBP).',
        'foto_kk_upload.max' => 'Ukuran Foto KK maksimal 5 MB.',
    ];

    public function mount($id)
    {
        $this->order = Pemesanan::with(['rumahSakit', 'user', 'pasien'])->findOrFail($id);

        $user = auth()->user();
        $isStaff = $user && ($user->hasRole('admin') || $user->hasRole('operator'));
        $isPendingGuestOrder = (int) session('pending_order_id') === (int) $this->order->id;

        if ($this->order->user_id !== null) {
            if ((int) $this->order->user_id !== (int) $user?->id && !$isStaff) {
                abort(403, 'Anda tidak memiliki akses untuk membuka formulir pesanan ini.');
            }
        } elseif ($user) {
            if ($isPendingGuestOrder) {
                $this->order->update(['user_id' => $user->id]);
            } elseif (!$isStaff) {
                abort(403, 'Pesanan ini tidak terkait dengan akun Anda.');
            }
        }

        $this->tipe_pasien = $this->order->tipe_pasien ?: 'baru';
        $this->selected_pasien_id = $this->order->pasien_id ? (int) $this->order->pasien_id : null;

        // Data Pemohon / Pendamping
        $this->nama_pendamping = (string) ($this->order->nama_pendamping ?: ($user?->name ?? ''));
        $this->hubungan_pendamping = (string) ($this->order->hubungan_pendamping ?: 'Diri Sendiri');
        $this->no_hp_pendamping = (string) ($this->order->no_hp_pendamping ?: ($user?->phone ?? ''));

        // Populate data pasien
        $this->nama_pasien = (string) ($this->order->nama_pasien ?: ($user?->name ?? ''));
        $rawNik = (string) ($this->order->nik_pasien ?: ($user?->masyarakat?->nik ?? ''));
        $this->nik_pasien = ($rawNik === '-' ? '' : $rawNik);

        if ($this->order->usia_pasien && $this->order->usia_pasien !== '-') {
            $this->usia_pasien = $this->order->usia_pasien;
        } elseif ($user?->masyarakat?->tanggal_lahir) {
            try {
                $this->usia_pasien = Carbon::parse($user->masyarakat->tanggal_lahir)->age . ' Tahun';
            } catch (\Exception $e) {
                $this->usia_pasien = '';
            }
        } else {
            $this->usia_pasien = '';
        }

        $rawHp = (string) ($this->order->no_hp_kontak ?: ($user?->phone ?? ''));
        $this->no_hp_kontak = ($rawHp === '-' ? '' : $rawHp);
        $this->jumlah_pendamping = (int) ($this->order->jumlah_pendamping ?: 1);

        // Dokumen KTP & KK yang sudah ada (dari order atau profil pasien)
        $this->foto_ktp_existing = $this->order->foto_ktp ?: $this->order->pasien?->foto_ktp;
        $this->foto_kk_existing = $this->order->foto_kk ?: $this->order->pasien?->foto_kk;

        // Keperluan penggunaan
        $kep = $this->order->keperluan_penggunaan ?: 'Kontrol Rutin';
        if (str_starts_with($kep, 'Lainnya: ') || str_starts_with($kep, 'Lainnya - ')) {
            $this->keperluan_penggunaan = 'Lainnya';
            $this->keperluan_lainnya = trim(preg_replace('/^Lainnya[:\-]\s*/i', '', $kep));
        } elseif (in_array($kep, ['Kontrol Rutin', 'IGD', 'IGD Darurat', 'Pulang Rawat Inap'])) {
            $this->keperluan_penggunaan = ($kep === 'IGD Darurat' ? 'IGD' : $kep);
        } else {
            $this->keperluan_penggunaan = 'Kontrol Rutin';
        }

        $this->diagnosa_medis = $this->order->diagnosa_medis === '-' ? '' : (string) $this->order->diagnosa_medis;
        $this->kondisi_pasien = (string) $this->order->kondisi_pasien;

        $this->tanggal_jemput = $this->order->tanggal_jemput ? Carbon::parse($this->order->tanggal_jemput)->format('Y-m-d') : now()->format('Y-m-d');
        $this->jam_jemput = $this->order->jam_jemput ?: now()->format('H:i');

        $this->lokasi_jemput = (string) $this->order->lokasi_jemput;
        $this->jemput_lat = (float) $this->order->jemput_lat;
        $this->jemput_lng = (float) $this->order->jemput_lng;

        $this->rumah_sakit_id = $this->order->rumah_sakit_id ? (int) $this->order->rumah_sakit_id : null;
        $this->tujuan_lokasi = (string) ($this->order->tujuan_lokasi ?: '');
        $this->catatan_tambahan = (string) ($this->order->catatan_tambahan ?: '');
    }

    public function updatedSelectedPasienId($val): void
    {
        if ($val && auth()->check()) {
            $pasien = Pasien::where('user_id', auth()->id())->find($val);
            if ($pasien) {
                $this->tipe_pasien = 'rutin';
                $this->nama_pasien = (string) $pasien->nama_pasien;
                $this->nik_pasien = (string) ($pasien->nik ?? '');
                $this->usia_pasien = (string) ($pasien->usia_pasien ?? '');
                $this->no_hp_kontak = (string) ($pasien->no_hp_kontak ?? $this->no_hp_pendamping);
                if (!empty($pasien->riwayat_diagnosa)) {
                    $this->diagnosa_medis = (string) $pasien->riwayat_diagnosa;
                }
                if (!empty($pasien->alamat) && empty($this->lokasi_jemput)) {
                    $this->lokasi_jemput = (string) $pasien->alamat;
                }
                $this->foto_ktp_existing = $pasien->foto_ktp;
                $this->foto_kk_existing = $pasien->foto_kk;
                $this->pasien_tanpa_identitas = false;
            }
        }
    }

    public function setTipePasien(string $tipe): void
    {
        $this->tipe_pasien = in_array($tipe, ['baru', 'rutin']) ? $tipe : 'baru';
        if ($this->tipe_pasien === 'baru') {
            $this->selected_pasien_id = null;
        } elseif (auth()->check()) {
            $first = Pasien::where('user_id', auth()->id())->latest('updated_at')->first();
            if ($first) {
                $this->selected_pasien_id = $first->id;
                $this->updatedSelectedPasienId($first->id);
            }
        }
    }

    public function updatedRumahSakitId($val)
    {
        if ($val) {
            $rs = RumahSakit::find($val);
            if ($rs) {
                $this->tujuan_lokasi = $rs->nama . ' - ' . $rs->alamat;
            }
        }
    }

    public function saveCompleteOrder()
    {
        $this->rumah_sakit_id = !empty($this->rumah_sakit_id) ? (int) $this->rumah_sakit_id : null;

        $this->validate();

        // Simpan upload Foto KTP & KK jika ada file baru
        $fotoKtpPath = $this->foto_ktp_existing;
        if ($this->foto_ktp_upload) {
            $fotoKtpPath = $this->foto_ktp_upload->store('dokumen/pasien/ktp', 'public');
        }

        $fotoKkPath = $this->foto_kk_existing;
        if ($this->foto_kk_upload) {
            $fotoKkPath = $this->foto_kk_upload->store('dokumen/pasien/kk', 'public');
        }

        $keperluan = $this->keperluan_penggunaan;
        if ($keperluan === 'Lainnya') {
            $keperluan = 'Lainnya: ' . ($this->keperluan_lainnya ?: 'Tidak disebutkan');
        }

        $cleanNik = (!$this->pasien_tanpa_identitas && trim($this->nik_pasien) !== '' && trim($this->nik_pasien) !== '-')
            ? trim($this->nik_pasien)
            : null;

        // Simpan / perbarui profil Pasien Rutin untuk menghindari isi ulang & mencegah data ganda berdasarkan NIK
        $pasienId = $this->selected_pasien_id;
        if (auth()->check() && $this->simpan_ke_daftar_pasien) {
            $pasienPayload = [
                'user_id' => auth()->id(),
                'nama_pasien' => $this->nama_pasien,
                'usia_pasien' => $this->usia_pasien,
                'no_hp_kontak' => $this->no_hp_kontak,
                'alamat' => $this->lokasi_jemput,
                'riwayat_diagnosa' => $this->diagnosa_medis ?: null,
                'foto_ktp' => $fotoKtpPath,
                'foto_kk' => $fotoKkPath,
            ];

            if ($cleanNik) {
                $existingByNik = Pasien::where('nik', $cleanNik)->first();
                if ($existingByNik) {
                    if ((int) $existingByNik->user_id === (int) auth()->id()) {
                        $existingByNik->update($pasienPayload);
                        $pasienId = $existingByNik->id;
                    }
                } else {
                    $pasien = Pasien::create(array_merge($pasienPayload, ['nik' => $cleanNik]));
                    $pasienId = $pasien->id;
                }
            } elseif ($pasienId) {
                $existing = Pasien::where('user_id', auth()->id())->find($pasienId);
                if ($existing) {
                    $existing->update($pasienPayload);
                }
            } else {
                $pasien = Pasien::create(array_merge($pasienPayload, ['nik' => null]));
                $pasienId = $pasien->id;
            }
        }

        $this->order->update([
            'pasien_id' => $pasienId,
            'tipe_pasien' => $this->tipe_pasien,
            'nama_pasien' => $this->nama_pasien,
            'nik_pasien' => $cleanNik ?: 'Belum Diketahui',
            'usia_pasien' => $this->usia_pasien,
            'no_hp_kontak' => $this->no_hp_kontak,
            'jumlah_pendamping' => $this->jumlah_pendamping,
            'nama_pendamping' => $this->nama_pendamping,
            'hubungan_pendamping' => $this->hubungan_pendamping,
            'no_hp_pendamping' => $this->no_hp_pendamping,
            'keperluan_penggunaan' => $keperluan,
            'diagnosa_medis' => $this->diagnosa_medis ?: '-',
            'kondisi_pasien' => $this->kondisi_pasien,
            'tanggal_jemput' => $this->tanggal_jemput,
            'jam_jemput' => $this->jam_jemput,
            'lokasi_jemput' => $this->lokasi_jemput,
            'jemput_lat' => $this->jemput_lat,
            'jemput_lng' => $this->jemput_lng,
            'rumah_sakit_id' => $this->rumah_sakit_id,
            'tujuan_lokasi' => $this->tujuan_lokasi,
            'catatan_tambahan' => $this->catatan_tambahan,
            'foto_ktp' => $fotoKtpPath,
            'foto_kk' => $fotoKkPath,
            'is_form_complete' => true,
        ]);

        session()->forget(['pending_order_id', 'pending_order_code', 'url.intended']);

        session()->flash('success', 'Formulir kebutuhan ambulans & dokumen pasien berhasil disimpan!');

        return redirect()->route('masyarakat.tracking', $this->order->id);
    }

    public function render()
    {
        $rumahSakits = RumahSakit::orderBy('nama', 'asc')->get();
        $savedPasiens = auth()->check()
            ? Pasien::where('user_id', auth()->id())->latest('updated_at')->get()
            : collect();

        return view('livewire.masyarakat.order-complete', [
            'rumahSakits' => $rumahSakits,
            'savedPasiens' => $savedPasiens,
        ])->layout('layouts.blank');
    }
}

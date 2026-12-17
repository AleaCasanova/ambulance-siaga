<?php

namespace App\Livewire\Masyarakat;

use App\Models\Pasien;
use App\Models\RumahSakit;
use App\Models\SettingAplikasi;
use App\Services\PemesananService;
use Livewire\Component;

class OrderCreate extends Component
{
    // Opsi Pasien Rutin (Tersimpan) vs Pasien Baru
    public string $tipe_pasien = 'baru';
    public ?int $selected_pasien_id = null;

    // Data Pemohon / Pendamping (Jika yang memesan bukan pasiennya sendiri)
    public string $hubungan_pendamping = 'Diri Sendiri';
    public string $nama_pendamping = '';
    public string $no_hp_pendamping = '';

    // Data Pasien & Pesanan
    public string $nama_pasien = '';
    public string $nik_pasien = '';
    public string $usia_pasien = '';
    public string $no_hp_kontak = '';
    public int $jumlah_pendamping = 1;
    public string $keperluan_penggunaan = 'IGD Darurat';
    public string $diagnosa_medis = '';
    public string $kondisi_pasien = '';
    public string $tanggal_jemput = '';
    public string $jam_jemput = '';
    public string $lokasi_jemput = '';
    public string $tujuan_lokasi = '';
    public float $jemput_lat = -7.7188;
    public float $jemput_lng = 109.0159;
    public ?int $rumah_sakit_id = null;
    public string $catatan_tambahan = '';
    public ?string $foto_ktp_saved = null;
    public ?string $foto_kk_saved = null;

    // Camera Verification Properties
    public ?string $photo_base64 = null;
    public ?float $photo_latitude = null;
    public ?float $photo_longitude = null;
    public ?string $photo_address = null;
    public ?string $photo_district = null;
    public ?string $photo_city = null;
    public ?string $photo_province = null;
    public ?string $photo_country = null;
    public ?string $photo_taken_at = null;
    public ?float $photo_accuracy = null;

    protected $rules = [
        'nama_pasien' => 'required|string|max:100',
        'usia_pasien' => 'required|string|max:30',
        'kondisi_pasien' => 'required|string|max:255',
        'lokasi_jemput' => 'required|string|max:255',
        'jemput_lat' => 'required|numeric',
        'jemput_lng' => 'required|numeric',
        'rumah_sakit_id' => 'nullable|exists:rumah_sakit,id',
        'catatan_tambahan' => 'nullable|string|max:255',
        'hubungan_pendamping' => 'nullable|string|max:60',
        'nama_pendamping' => 'nullable|string|max:120',
        'no_hp_pendamping' => 'nullable|string|max:30',
        'photo_base64' => 'required|string',
        'photo_latitude' => 'required|numeric',
        'photo_longitude' => 'required|numeric',
        'photo_taken_at' => 'required|date',
    ];

    protected $messages = [
        'photo_base64.required' => 'Silakan ambil foto langsung di lokasi kejadian beserta GPS aktif sebelum mengirim pesanan.',
        'photo_latitude.required' => 'Data lokasi (Latitude) dari foto tidak ditemukan.',
        'photo_longitude.required' => 'Data lokasi (Longitude) dari foto tidak ditemukan.',
        'photo_taken_at.required' => 'Data waktu (Timestamp) dari foto tidak ditemukan.',
    ];

    public function mount()
    {
        $defaultLat = (float) SettingAplikasi::getVal('default_lat', -7.7188);
        $defaultLng = (float) SettingAplikasi::getVal('default_lng', 109.0159);

        $this->jemput_lat = $defaultLat;
        $this->jemput_lng = $defaultLng;
        $this->lokasi_jemput = '';
        $this->tujuan_lokasi = 'Ditentukan Dispatcher (RS Rujukan Terdekat)';
        $this->tanggal_jemput = now()->format('Y-m-d');
        $this->jam_jemput = now()->format('H:i');

        if (auth()->check()) {
            $user = auth()->user();
            $this->nama_pendamping = (string) $user->name;
            $this->no_hp_pendamping = (string) ($user->phone ?? '');

            // Jika user sudah memiliki pasien rutin tersimpan, default-kan ke tab Pasien Rutin
            $firstSaved = Pasien::where('user_id', $user->id)->latest('updated_at')->first();
            if ($firstSaved) {
                $this->tipe_pasien = 'rutin';
                $this->selected_pasien_id = $firstSaved->id;
                $this->applySavedPasien($firstSaved);
            } else {
                $this->populateFromUserProfile($user);
            }
        }
    }

    protected function populateFromUserProfile($user): void
    {
        $this->nama_pasien = (string) $user->name;
        $this->no_hp_kontak = (string) ($user->phone ?? '');
        $this->nik_pasien = (string) ($user->masyarakat?->nik ?? '');
        if ($user->masyarakat?->tanggal_lahir) {
            try {
                $this->usia_pasien = \Carbon\Carbon::parse($user->masyarakat->tanggal_lahir)->age . ' Tahun';
            } catch (\Exception $e) {
                $this->usia_pasien = '-';
            }
        }
    }

    protected function applySavedPasien(Pasien $pasien): void
    {
        $this->nama_pasien = (string) $pasien->nama_pasien;
        $this->nik_pasien = (string) ($pasien->nik ?? '');
        $this->usia_pasien = (string) ($pasien->usia_pasien ?? '');
        $this->no_hp_kontak = (string) ($pasien->no_hp_kontak ?? $this->no_hp_pendamping);
        $this->diagnosa_medis = (string) ($pasien->riwayat_diagnosa ?? '');
        $this->foto_ktp_saved = $pasien->foto_ktp;
        $this->foto_kk_saved = $pasien->foto_kk;
        if (empty($this->lokasi_jemput) && !empty($pasien->alamat)) {
            $this->lokasi_jemput = (string) $pasien->alamat;
        }
    }

    public function setTipePasien(string $tipe): void
    {
        $this->tipe_pasien = in_array($tipe, ['baru', 'rutin']) ? $tipe : 'baru';

        if ($this->tipe_pasien === 'rutin' && auth()->check()) {
            $pasien = $this->selected_pasien_id
                ? Pasien::where('user_id', auth()->id())->find($this->selected_pasien_id)
                : Pasien::where('user_id', auth()->id())->latest('updated_at')->first();

            if ($pasien) {
                $this->selected_pasien_id = $pasien->id;
                $this->applySavedPasien($pasien);
            }
        } else {
            $this->selected_pasien_id = null;
            $this->foto_ktp_saved = null;
            $this->foto_kk_saved = null;
            if ($this->hubungan_pendamping === 'Diri Sendiri' && auth()->check()) {
                $this->populateFromUserProfile(auth()->user());
            } else {
                $this->nama_pasien = '';
                $this->nik_pasien = '';
                $this->usia_pasien = '';
                $this->diagnosa_medis = '';
            }
        }
    }

    public function updatedSelectedPasienId($val): void
    {
        if ($val && auth()->check()) {
            $pasien = Pasien::where('user_id', auth()->id())->find($val);
            if ($pasien) {
                $this->tipe_pasien = 'rutin';
                $this->applySavedPasien($pasien);
            }
        }
    }

    public function updatedHubunganPendamping($val): void
    {
        if ($this->tipe_pasien === 'baru') {
            if ($val === 'Diri Sendiri' && auth()->check()) {
                $this->populateFromUserProfile(auth()->user());
            } else {
                // Jika memesan untuk keluarga/orang lain, kosongkan nama pasien agar pemohon mengisi nama pasien sebenarnya
                if (auth()->check() && $this->nama_pasien === auth()->user()->name) {
                    $this->nama_pasien = '';
                    $this->nik_pasien = '';
                    $this->usia_pasien = '';
                }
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
        } else {
            $this->tujuan_lokasi = 'Ditentukan Dispatcher (RS Rujukan Terdekat)';
        }
    }

    public function updateCoordinates($lat, $lng, $address = null)
    {
        $this->jemput_lat = (float) $lat;
        $this->jemput_lng = (float) $lng;
        if ($address) {
            $this->lokasi_jemput = $address;
        }
    }

    public function submitOrder(PemesananService $service)
    {
        $this->rumah_sakit_id = !empty($this->rumah_sakit_id) ? (int) $this->rumah_sakit_id : null;

        $this->validate();

        $photoPath = null;
        if ($this->photo_base64) {
            $imageParts = explode(";base64,", $this->photo_base64);
            $imageBase64 = base64_decode($imageParts[1]);

            $fileName = 'ORDER_' . date('Ymd_His') . '_' . uniqid() . '.jpg';
            $filePath = 'order-verification/' . $fileName;

            \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, $imageBase64);
            $photoPath = $filePath;
        }

        $data = [
            'pasien_id' => $this->tipe_pasien === 'rutin' ? $this->selected_pasien_id : null,
            'tipe_pasien' => $this->tipe_pasien,
            'nama_pasien' => $this->nama_pasien,
            'nik_pasien' => $this->nik_pasien ?: null,
            'usia_pasien' => $this->usia_pasien ?: null,
            'no_hp_kontak' => $this->no_hp_kontak ?: ($this->no_hp_pendamping ?: null),
            'jumlah_pendamping' => $this->jumlah_pendamping ?: 1,
            'nama_pendamping' => $this->nama_pendamping ?: (auth()->user()?->name ?? null),
            'hubungan_pendamping' => $this->hubungan_pendamping ?: 'Diri Sendiri',
            'no_hp_pendamping' => $this->no_hp_pendamping ?: (auth()->user()?->phone ?? null),
            'keperluan_penggunaan' => 'IGD Darurat',
            'diagnosa_medis' => $this->diagnosa_medis ?: '-',
            'kondisi_pasien' => $this->kondisi_pasien,
            'tanggal_jemput' => now()->format('Y-m-d'),
            'jam_jemput' => now()->format('H:i'),
            'lokasi_jemput' => $this->lokasi_jemput,
            'tujuan_lokasi' => $this->tujuan_lokasi ?: 'Ditentukan Dispatcher (RS Rujukan Terdekat)',
            'jemput_lat' => $this->jemput_lat,
            'jemput_lng' => $this->jemput_lng,
            'rumah_sakit_id' => $this->rumah_sakit_id,
            'catatan_tambahan' => $this->catatan_tambahan,
            'photo_path' => $photoPath,
            'photo_latitude' => $this->photo_latitude,
            'photo_longitude' => $this->photo_longitude,
            'photo_address' => $this->photo_address,
            'photo_district' => $this->photo_district,
            'photo_city' => $this->photo_city,
            'photo_province' => $this->photo_province,
            'photo_country' => $this->photo_country,
            'photo_taken_at' => $this->photo_taken_at,
            'photo_accuracy' => $this->photo_accuracy,
            'foto_ktp' => $this->foto_ktp_saved,
            'foto_kk' => $this->foto_kk_saved,
        ];

        if ($this->rumah_sakit_id) {
            $rs = RumahSakit::find($this->rumah_sakit_id);
            if ($rs) {
                $data['tujuan_lokasi'] = $rs->nama . ' - ' . $rs->alamat;
                $data['tujuan_lat'] = $rs->lat;
                $data['tujuan_lng'] = $rs->lng;
            }
        }

        $order = $service->createOrder($data, auth()->id());

        if (auth()->check()) {
            // Jika menggunakan Pasien Rutin yang data & dokumennya sudah lengkap, langsung lewati form pelengkapan!
            $hasCompleteRoutineData = $this->tipe_pasien === 'rutin'
                && !empty($this->nik_pasien)
                && !empty($this->no_hp_kontak)
                && !empty($this->usia_pasien)
                && $this->usia_pasien !== '-'
                && !empty($this->foto_ktp_saved)
                && !empty($this->foto_kk_saved);

            if ($hasCompleteRoutineData) {
                $order->update(['is_form_complete' => true]);
                session()->flash('success', 'Pesanan ambulans darurat (Pasien Rutin) berhasil dikirim! Data & dokumen pasien otomatis terisi.');
                return redirect()->route('masyarakat.tracking', $order->id);
            }

            session()->put('pending_order_id', $order->id);
            session()->put('pending_order_code', $order->kode_order);
            session()->put('url.intended', route('masyarakat.order.complete', $order->id));

            session()->flash('success', 'Pesanan ambulans darurat berhasil dikirim ke armada! Silakan lengkapi formulir kebutuhan ambulans di bawah ini.');
            return redirect()->route('masyarakat.order.complete', $order->id);
        }

        // Untuk Guest
        session()->put('pending_order_id', $order->id);
        session()->put('pending_order_code', $order->kode_order);
        session()->put('url.intended', route('masyarakat.order.complete', $order->id));

        session()->flash('info', 'Pesanan ambulans darurat Anda (#' . $order->kode_order . ') berhasil dikirim ke armada! Silakan buat akun (Register) atau Login untuk melengkapi formulir kebutuhan medis pasien.');
        return redirect()->route('register');
    }

    public function render()
    {
        $rumahSakits = RumahSakit::orderBy('nama', 'asc')->get();
        $telepon = SettingAplikasi::getVal('telepon_darurat', '0812-3456-7890');
        $namaOrg = SettingAplikasi::getVal('nama_organisasi', 'Ambulans Siaga');
        $savedPasiens = auth()->check()
            ? Pasien::where('user_id', auth()->id())->latest('updated_at')->get()
            : collect();

        $incompleteOrders = auth()->check()
            ? \App\Models\Pemesanan::where('user_id', auth()->id())
                ->where('status', '!=', 'dibatalkan')
                ->where(function ($q) {
                    $q->where('is_form_complete', false)->orWhereNull('is_form_complete');
                })
                ->latest('id')
                ->take(5)
                ->get()
                ->filter(fn ($o) => $o->needsFormCompletion())
                ->values()
            : collect();

        return view('livewire.masyarakat.order-create', [
            'rumahSakits' => $rumahSakits,
            'telepon' => $telepon,
            'namaOrg' => $namaOrg,
            'savedPasiens' => $savedPasiens,
            'incompleteOrders' => $incompleteOrders,
        ])->layout('layouts.blank');
    }
}

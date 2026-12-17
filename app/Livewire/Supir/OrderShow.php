<?php

namespace App\Livewire\Supir;

use App\Models\Pemesanan;
use App\Services\PemesananService;
use App\Services\TrackingService;
use Livewire\Component;

class OrderShow extends Component
{
    public int $orderId;

    /** Status GPS tracking aktif/nonaktif dari browser supir */
    public bool $gpsActive = false;

    public function mount($id)
    {
        $this->orderId = $id;
    }

    /**
     * Toggle GPS tracking aktif/nonaktif.
     * Saat diaktifkan, JavaScript di view akan mulai watchPosition().
     */
    public function toggleGpsTracking()
    {
        $this->gpsActive = !$this->gpsActive;

        if ($this->gpsActive) {
            $this->dispatch('gps-tracking-start');
            session()->flash('info', '🛰️ GPS Tracking diaktifkan. Posisi ambulans akan dikirim otomatis.');
        } else {
            $this->dispatch('gps-tracking-stop');
            session()->flash('info', 'GPS Tracking dinonaktifkan.');
        }
    }

    /**
     * Menerima koordinat GPS nyata dari browser supir (dipanggil oleh JS navigator.geolocation).
     * Koordinat langsung disimpan ke tabel tracking_gps dan update lokasi supir.
     */
    public function updateGpsLocation(TrackingService $service, float $lat, float $lng, float $kecepatan = 0, int $heading = 0)
    {
        $order = Pemesanan::with('supir')->find($this->orderId);

        if (!$order || !$order->supir_id) {
            return;
        }

        // Hanya record GPS jika order sedang berjalan
        if (!in_array($order->status, ['menuju_lokasi', 'membawa_pasien', 'diproses'])) {
            return;
        }

        $service->recordLocation(
            $this->orderId,
            $order->supir_id,
            round($lat, 7),
            round($lng, 7),
            (int) $kecepatan,
            $heading
        );

        // Broadcast ke client yang sedang melihat tracking order ini
        $this->dispatch('gps-updated', [
            'lat' => (float) $lat,
            'lng' => (float) $lng
        ]);
    }

    /**
     * Laporkan kendala lapangan & tunda alarm watchdog selama 5 menit.
     */
    public function snoozeWatchdogAlert(TrackingService $service, string $reason = 'Kendala lalu lintas / macet')
    {
        $order = Pemesanan::findOrFail($this->orderId);
        $user = auth()->user();
        $supir = $user?->supir;

        if ($user && $user->role?->name === 'supir' && $order->supir_id !== $supir?->id) {
            return;
        }

        $cleanReason = trim(strip_tags($reason)) ?: 'Kendala lalu lintas / macet';
        $service->snoozeDriverMovementAlert($order->id, $cleanReason, auth()->id());

        $this->dispatch('watchdog-snoozed', ['minutes' => 5]);
        session()->flash('info', "Kendala dilaporkan ke Operator ({$cleanReason}). Pengingat alarm ditunda 5 menit.");
    }

    public function updateStatus(PemesananService $service, $newStatus)
    {
        $order = Pemesanan::findOrFail($this->orderId);
        $user = auth()->user();
        $supir = $user?->supir;

        // Supir hanya dapat memperbarui pesanan miliknya sendiri
        if ($user && $user->role?->name === 'supir' && $order->supir_id !== $supir?->id) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk memperbarui tugas supir lain.');
            return;
        }

        // Definisi alur tahapan berurutan (State Machine Transition Map)
        $allowedTransitions = [
            'menunggu_konfirmasi_supir' => ['diproses'],
            'diproses'                  => ['menuju_lokasi'],
            'menuju_lokasi'             => ['membawa_pasien'],
            'membawa_pasien'            => ['selesai'],
        ];

        // Validasi alur berurutan: supir tidak dapat melompati tahapan penjemputan
        $allowedNext = $allowedTransitions[$order->status] ?? [];

        if (!in_array($newStatus, $allowedNext)) {
            $labels = [
                'menunggu_konfirmasi_supir' => 'Menunggu Konfirmasi',
                'diproses'                  => 'Tugas Diterima / Bersiap',
                'menuju_lokasi'             => 'Menuju Titik Jemput',
                'membawa_pasien'            => 'Evakuasi Menuju RS',
                'selesai'                   => 'Selesai di RS',
            ];
            $fromLabel = $labels[$order->status] ?? strtoupper(str_replace('_', ' ', $order->status));
            $targetLabel = $labels[$newStatus] ?? strtoupper(str_replace('_', ' ', $newStatus));

            session()->flash('warning', "Tahapan tugas tidak dapat dilompati! Anda saat ini berada di tahap '{$fromLabel}'. Harap selesaikan tahapan operasional secara bertahap sebelum melanjutkan ke '{$targetLabel}'.");
            return;
        }

        $keterangan = match ($newStatus) {
            'diproses'        => 'Supir mengonfirmasi dan menerima tugas evakuasi.',
            'menuju_lokasi'   => 'Ambulans mulai meluncur dari pangkalan menuju titik penjemputan pasien.',
            'membawa_pasien'  => 'Pasien telah dijemput dan sedang dalam perjalanan evakuasi medis menuju Rumah Sakit.',
            'selesai'         => 'Evakuasi selesai. Pasien telah tiba dengan selamat dan diserahterimakan ke IGD Rumah Sakit.',
            default           => null,
        };

        $service->updateStatus($this->orderId, $newStatus, $keterangan, auth()->id());
        session()->flash('success', "Status tugas diperbarui ke: " . strtoupper(str_replace('_', ' ', $newStatus)));

        $order = Pemesanan::with('latestTracking')->find($this->orderId);
        
        $poskoLat = -7.7050;
        $poskoLng = 108.9950;

        if ($newStatus === 'menuju_lokasi' || $newStatus === 'diproses') {
            $currentLat = $order->latestTracking ? (float)$order->latestTracking->lat : $poskoLat;
            $currentLng = $order->latestTracking ? (float)$order->latestTracking->lng : $poskoLng;
        } elseif ($newStatus === 'membawa_pasien') {
            $currentLat = (float)($order->jemput_lat ?: $poskoLat);
            $currentLng = (float)($order->jemput_lng ?: $poskoLng);
        } else {
            $currentLat = $order->latestTracking ? (float)$order->latestTracking->lat : $poskoLat;
            $currentLng = $order->latestTracking ? (float)$order->latestTracking->lng : $poskoLng;
        }

        $this->dispatch('status-changed', [
            'status' => $newStatus
        ]);

        $this->dispatch('gps-updated', [
            'lat' => $currentLat,
            'lng' => $currentLng,
            'status' => $newStatus,
        ]);
    }

    /**
     * Menolak penugasan jika masih berstatus menunggu_konfirmasi_supir
     */
    public function rejectTask()
    {
        $order = Pemesanan::findOrFail($this->orderId);
        $user = auth()->user();
        $supir = $user?->supir;

        if ($user && $user->role?->name === 'supir' && $order->supir_id !== $supir?->id) {
            session()->flash('error', 'Anda tidak berwenang menolak tugas supir lain.');
            return;
        }

        if ($order->status === 'menunggu_konfirmasi_supir') {
            $amb = $order->ambulans;
            $order->update([
                'supir_id' => null,
                'ambulans_id' => null,
                'status' => 'menunggu',
                'waktu_respon' => null,
            ]);

            if ($amb) {
                $amb->update(['status' => 'Tersedia']);
            }

            \App\Models\StatusPerjalanan::create([
                'pemesanan_id' => $order->id,
                'status' => 'menunggu',
                'keterangan' => 'Supir menolak penugasan dari detail tugas. Pesanan kembali antre.',
                'created_by' => auth()->id(),
            ]);

            \App\Services\AuditLogService::log('REJECT_ORDER', 'Pemesanan', "Supir menolak tugas #{$order->kode_order}", auth()->id());
            session()->flash('warning', 'Penugasan telah ditolak. Pesanan dikembalikan ke antrean dispatch.');
            return $this->redirectRoute('supir.tugas.index');
        }
    }

    /**
     * Simulasi GPS — hanya untuk keperluan demo/testing.
     * Di production, gunakan GPS nyata via toggleGpsTracking().
     */
    public function simulateGpsStep(TrackingService $service)
    {
        $newGps = $service->simulateMovement($this->orderId);
        if ($newGps) {
            $order = Pemesanan::find($this->orderId);
            $targetLat = in_array($order->status, ['menuju_lokasi', 'diproses']) 
                ? (float) ($order->jemput_lat ?: -7.7188) 
                : ($order->tujuan_lat ? (float)$order->tujuan_lat : ($order->rumahSakit?->lat ?? -7.7289));
            $targetLng = in_array($order->status, ['menuju_lokasi', 'diproses']) 
                ? (float) ($order->jemput_lng ?: 109.0159) 
                : ($order->tujuan_lng ? (float)$order->tujuan_lng : ($order->rumahSakit?->lng ?? 109.0094));

            $arrived = (abs((float)$newGps->lat - $targetLat) < 0.0003 && abs((float)$newGps->lng - $targetLng) < 0.0003);

            $this->dispatch('gps-updated', [
                'lat' => (float) $newGps->lat,
                'lng' => (float) $newGps->lng,
                'status' => $order->status,
                'arrived' => $arrived,
            ]);

            if ($arrived) {
                session()->flash('success', 'Ambulans telah tiba di lokasi tujuan!');
            }
        } else {
            $this->dispatch('gps-updated', ['arrived' => true]);
            session()->flash('info', 'Simulasi tidak berjalan (Status pesanan tidak sesuai).');
        }
    }

    public function render(TrackingService $trackingService)
    {
        $order = Pemesanan::with([
            'user',
            'supir.user',
            'ambulans',
            'rumahSakit',
            'statusPerjalanan.creator',
            'latestTracking'
        ])->findOrFail($this->orderId);

        $watchdogAlert = $trackingService->evaluateDriverMovementAlert($order);

        $poskoLat = -7.7050;
        $poskoLng = 108.9950;

        if ($order->latestTracking) {
            $currentLat = (float) $order->latestTracking->lat;
            $currentLng = (float) $order->latestTracking->lng;
        } else {
            if (in_array($order->status, ['diproses', 'menuju_lokasi'])) {
                // Di tahap menuju lokasi, ambulans mulai dari Posko Siaga
                $currentLat = $poskoLat;
                $currentLng = $poskoLng;
            } elseif ($order->status === 'membawa_pasien') {
                // Di tahap membawa pasien, ambulans mulai dari titik jemput
                $currentLat = (float) ($order->jemput_lat ?: $poskoLat);
                $currentLng = (float) ($order->jemput_lng ?: $poskoLng);
            } else {
                $currentLat = $poskoLat;
                $currentLng = $poskoLng;
            }
        }

        $this->dispatch('watchdog-evaluated', $watchdogAlert);

        return view('livewire.supir.order-show', [
            'order'         => $order,
            'currentLat'    => $currentLat,
            'currentLng'    => $currentLng,
            'watchdogAlert' => $watchdogAlert,
        ]);
    }
}

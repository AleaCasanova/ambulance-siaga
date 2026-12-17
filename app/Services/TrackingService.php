<?php

namespace App\Services;

use App\Models\Pemesanan;
use App\Models\Supir;
use App\Models\TrackingGps;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TrackingService
{
    public function recordLocation(int $orderId, int $supirId, float $lat, float $lng, int $kecepatan = 35, int $heading = 0): TrackingGps
    {
        // Update lokasi terakhir pada profil supir
        Supir::where('id', $supirId)->update([
            'lokasi_terakhir_lat' => $lat,
            'lokasi_terakhir_lng' => $lng,
        ]);

        // Cek rekaman terakhir untuk optimasi performa database saat kendaraan berhenti/lampu merah
        $lastRecord = TrackingGps::where('pemesanan_id', $orderId)
            ->latest('recorded_at')
            ->first();

        if ($lastRecord) {
            $distDelta = hypot((float)$lastRecord->lat - $lat, (float)$lastRecord->lng - $lng);
            // Jika kendaraan belum berpindah (> 2 meter) dan baru saja dicatat kurang dari 3 detik lalu, gunakan rekaman terakhir
            if ($distDelta < 0.00002 && $lastRecord->recorded_at && $lastRecord->recorded_at->diffInSeconds(now()) < 3) {
                return $lastRecord;
            }
        }

        return TrackingGps::create([
            'pemesanan_id' => $orderId,
            'supir_id' => $supirId,
            'lat' => $lat,
            'lng' => $lng,
            'kecepatan' => $kecepatan,
            'heading' => $heading,
            'recorded_at' => now(),
        ]);
    }

    /**
     * Mengambil daftar titik koordinat jalan raya dari OSRM untuk simulasi gerakan yang presisi menyusuri aspal jalan.
     */
    private function getRoadWaypoints(float $startLat, float $startLng, float $targetLat, float $targetLng): array
    {
        $cacheKey = 'osrm_waypoints_' . md5("{$startLat}_{$startLng}_{$targetLat}_{$targetLng}");
        return Cache::remember($cacheKey, 3600, function () use ($startLat, $startLng, $targetLat, $targetLng) {
            try {
                $url = "https://router.project-osrm.org/route/v1/driving/{$startLng},{$startLat};{$targetLng},{$targetLat}?overview=full&geometries=geojson";
                $response = Http::timeout(4)->get($url);
                if ($response->successful()) {
                    $coordinates = $response->json('routes.0.geometry.coordinates');
                    if (is_array($coordinates) && count($coordinates) > 1) {
                        return array_map(function ($point) {
                            return ['lat' => (float)$point[1], 'lng' => (float)$point[0]];
                        }, $coordinates);
                    }
                }
            } catch (\Throwable $e) {
                // Ignore fallback to linear
            }
            return [];
        });
    }

    /**
     * Memajukan koordinat ambulans menyusuri jalur aspal jalan OSRM secara mulus dan presisi.
     */
    public function simulateMovement(int $orderId): ?TrackingGps
    {
        $order = Pemesanan::with(['latestTracking', 'supir', 'rumahSakit'])->find($orderId);
        if (!$order || !$order->supir_id) {
            return null;
        }

        $poskoLat = -7.7050;
        $poskoLng = 108.9950;
        $lastGps = $order->latestTracking;

        if ($lastGps) {
            $currentLat = (float) $lastGps->lat;
            $currentLng = (float) $lastGps->lng;
        } else {
            if (in_array($order->status, ['menuju_lokasi', 'diproses'])) {
                $currentLat = $poskoLat; // Posko Siaga Cilacap
                $currentLng = $poskoLng;
            } else {
                $currentLat = (float) ($order->jemput_lat ?: $poskoLat);
                $currentLng = (float) ($order->jemput_lng ?: $poskoLng);
            }
        }

        // Tentukan titik awal rute dan target pergerakan berdasarkan status order
        if (in_array($order->status, ['menuju_lokasi', 'diproses'])) {
            $startLat = $poskoLat;
            $startLng = $poskoLng;
            $targetLat = (float) ($order->jemput_lat ?: -7.7188);
            $targetLng = (float) ($order->jemput_lng ?: 109.0159);
        } elseif ($order->status === 'membawa_pasien') {
            $startLat = (float) ($order->jemput_lat ?: $poskoLat);
            $startLng = (float) ($order->jemput_lng ?: $poskoLng);
            $targetLat = $order->tujuan_lat ? (float) $order->tujuan_lat : ($order->rumahSakit?->lat ?? -7.7289);
            $targetLng = $order->tujuan_lng ? (float) $order->tujuan_lng : ($order->rumahSakit?->lng ?? 109.0094);
        } else {
            return null;
        }

        // Ambil daftar titik koordinat rute jalan raya OSRM
        $waypoints = $this->getRoadWaypoints($startLat, $startLng, $targetLat, $targetLng);

        if (!empty($waypoints)) {
            // Cari index titik terdekat dari posisi saat ini
            $closestIndex = 0;
            $minDist = PHP_FLOAT_MAX;
            foreach ($waypoints as $idx => $pt) {
                $dist = hypot($pt['lat'] - $currentLat, $pt['lng'] - $currentLng);
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $closestIndex = $idx;
                }
            }

            // Majukan ~10% dari total titik rute (minimal 3 waypoint per step)
            $stepSize = max(3, (int) ceil(count($waypoints) * 0.10));
            $nextIndex = $closestIndex + $stepSize;

            if ($nextIndex >= count($waypoints) - 1) {
                $newLat = $targetLat;
                $newLng = $targetLng;
            } else {
                $newLat = $waypoints[$nextIndex]['lat'];
                $newLng = $waypoints[$nextIndex]['lng'];
            }
        } else {
            // Fallback interpolasi linear jika koneksi OSRM lambat
            $diffLat = $targetLat - $currentLat;
            $diffLng = $targetLng - $currentLng;

            if (abs($diffLat) < 0.0004 && abs($diffLng) < 0.0004) {
                $newLat = $targetLat;
                $newLng = $targetLng;
            } else {
                $newLat = $currentLat + ($diffLat * 0.20);
                $newLng = $currentLng + ($diffLng * 0.20);
            }
        }

        $diffLat = $newLat - $currentLat;
        $diffLng = $newLng - $currentLng;

        // Hitung sudut heading estimasi
        $heading = round(rad2deg(atan2($diffLng, $diffLat)));
        if ($heading < 0) {
            $heading += 360;
        }

        return $this->recordLocation(
            $orderId,
            $order->supir_id,
            round($newLat, 7),
            round($newLng, 7),
            rand(35, 60),
            $heading
        );
    }

    /**
     * Hitung jarak permukaan antara dua koordinat GPS dalam satuan meter (Haversine).
     */
    public function haversineMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusM = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        return $earthRadiusM * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    /**
     * Evaluasi apakah armada supir diam terlalu lama setelah menerima tugas atau saat di perjalanan.
     * Menggunakan pengecualian radius < 100m dari target (sudah tiba) serta dukungan snooze 5 menit.
     *
     * @return array{
     *   is_alert: bool,
     *   near_target: bool,
     *   snoozed: bool,
     *   reason: ?string,
     *   title: string,
     *   message: string,
     *   idle_seconds: int,
     *   distance_to_target_m: ?int
     * }
     */
    public function evaluateDriverMovementAlert(
        Pemesanan $order,
        int $notDepartedThresholdSec = 120,
        int $stalledThresholdSec = 180
    ): array {
        $base = [
            'is_alert' => false,
            'near_target' => false,
            'snoozed' => false,
            'reason' => null,
            'title' => '',
            'message' => '',
            'idle_seconds' => 0,
            'distance_to_target_m' => null,
        ];

        if (!in_array($order->status, ['diproses', 'menuju_lokasi', 'membawa_pasien'], true)) {
            return $base;
        }

        if (Cache::has("driver_watchdog_snooze_{$order->id}")) {
            $base['snoozed'] = true;
            return $base;
        }

        $targetLat = $order->status === 'membawa_pasien'
            ? ($order->tujuan_lat ? (float) $order->tujuan_lat : ($order->rumahSakit?->lat ? (float) $order->rumahSakit->lat : null))
            : ($order->jemput_lat ? (float) $order->jemput_lat : null);
        $targetLng = $order->status === 'membawa_pasien'
            ? ($order->tujuan_lng ? (float) $order->tujuan_lng : ($order->rumahSakit?->lng ? (float) $order->rumahSakit->lng : null))
            : ($order->jemput_lng ? (float) $order->jemput_lng : null);

        $recentPoints = TrackingGps::where('pemesanan_id', $order->id)
            ->orderByDesc('recorded_at')
            ->limit(40)
            ->get();

        $latestPoint = $recentPoints->first();
        $curLat = $latestPoint ? (float) $latestPoint->lat : ($order->supir?->lokasi_terakhir_lat ? (float) $order->supir->lokasi_terakhir_lat : null);
        $curLng = $latestPoint ? (float) $latestPoint->lng : ($order->supir?->lokasi_terakhir_lng ? (float) $order->supir->lokasi_terakhir_lng : null);

        if ($curLat !== null && $curLng !== null && $targetLat !== null && $targetLng !== null) {
            $distToTarget = (int) round($this->haversineMeters($curLat, $curLng, $targetLat, $targetLng));
            $base['distance_to_target_m'] = $distToTarget;

            // Sudah tiba / sangat dekat titik jemput atau RS (< 100 meter): jangan picu alarm bising
            if ($distToTarget < 100) {
                $base['near_target'] = true;
                return $base;
            }
        }

        // Kondisi 1: Supir sudah menerima tugas (status = diproses) namun belum berangkat
        if ($order->status === 'diproses') {
            $anchorTime = $order->waktu_respon ?? $order->updated_at;
            $idleSec = $anchorTime ? (int) $anchorTime->diffInSeconds(now()) : 0;
            $base['idle_seconds'] = $idleSec;

            // Jika ada titik GPS dalam 2 menit terakhir yang sudah bergerak >= 30m, anggap sudah bergerak
            $hasMoved = false;
            if ($recentPoints->count() >= 2 && $latestPoint) {
                $oldestPoint = $recentPoints->last();
                if ($this->haversineMeters((float) $latestPoint->lat, (float) $latestPoint->lng, (float) $oldestPoint->lat, (float) $oldestPoint->lng) >= 30) {
                    $hasMoved = true;
                }
            }

            if ($idleSec >= $notDepartedThresholdSec && !$hasMoved) {
                $menit = max(1, (int) floor($idleSec / 60));
                return array_merge($base, [
                    'is_alert' => true,
                    'reason' => 'belum_berangkat',
                    'title' => 'Segera Berangkat ke Lokasi Pasien',
                    'message' => "Tugas #{$order->kode_order} sudah diterima {$menit} menit lalu, tetapi armada belum mulai bergerak. Segera klik Tahap 1 dan menuju lokasi penjemputan.",
                ]);
            }

            return $base;
        }

        // Kondisi 2: Status menuju_lokasi / membawa_pasien tetapi berhenti terlalu lama di satu titik
        $anchorTime = $order->statusPerjalanan()
            ->where('status', $order->status)
            ->latest('created_at')
            ->value('created_at') ?? $order->updated_at;

        if ($recentPoints->isEmpty()) {
            $idleSec = $anchorTime ? (int) \Carbon\Carbon::parse($anchorTime)->diffInSeconds(now()) : 0;
            $base['idle_seconds'] = $idleSec;

            if ($idleSec >= $stalledThresholdSec) {
                $menit = max(1, (int) floor($idleSec / 60));
                return array_merge($base, [
                    'is_alert' => true,
                    'reason' => 'berhenti_di_jalan',
                    'title' => 'Armada Belum Mengirim Pergerakan GPS',
                    'message' => "Status berjalan sudah aktif {$menit} menit tanpa pembaruan posisi GPS. Aktifkan siaran GPS dan lanjutkan perjalanan.",
                ]);
            }

            return $base;
        }

        // Cari titik terlama dari rangkaian posisi diam (perpindahan < 25 meter dan kecepatan <= 3 km/jam)
        $clusterAnchorTime = $latestPoint->recorded_at ?? now();
        $anchorLat = (float) $latestPoint->lat;
        $anchorLng = (float) $latestPoint->lng;

        foreach ($recentPoints as $pt) {
            $movedM = $this->haversineMeters($anchorLat, $anchorLng, (float) $pt->lat, (float) $pt->lng);
            if ($movedM >= 25 || (int) $pt->kecepatan > 3) {
                break;
            }
            if ($pt->recorded_at) {
                $clusterAnchorTime = $pt->recorded_at;
            }
        }

        $idleSec = (int) $clusterAnchorTime->diffInSeconds(now());
        $base['idle_seconds'] = $idleSec;

        if ($idleSec >= $stalledThresholdSec) {
            $menit = max(1, (int) floor($idleSec / 60));
            return array_merge($base, [
                'is_alert' => true,
                'reason' => 'berhenti_di_jalan',
                'title' => 'Armada Terdeteksi Berhenti di Titik yang Sama',
                'message' => "Posisi ambulans terpantau diam selama {$menit} menit pada koordinat yang sama. Segera lanjutkan perjalanan menjemput/mengantar pasien atau laporkan kendala jalan.",
            ]);
        }

        return $base;
    }

    /**
     * Tunda alarm watchdog selama 5 menit saat supir melaporkan kendala lapangan yang valid.
     */
    public function snoozeDriverMovementAlert(int $orderId, string $reason, ?int $userId = null): void
    {
        Cache::put("driver_watchdog_snooze_{$orderId}", [
            'reason' => $reason,
            'snoozed_at' => now()->toIso8601String(),
        ], now()->addMinutes(5));

        $order = Pemesanan::find($orderId);
        if ($order) {
            \App\Models\StatusPerjalanan::create([
                'pemesanan_id' => $order->id,
                'status' => $order->status,
                'keterangan' => "Kendala perjalanan dilaporkan supir (Tunda alarm 5 menit): {$reason}",
                'created_by' => $userId,
            ]);

            \App\Services\AuditLogService::log(
                'DRIVER_WATCHDOG_SNOOZE',
                'Pemesanan',
                "Supir menunda alarm diam #{$order->kode_order} dengan alasan: {$reason}",
                $userId
            );
        }
    }
}

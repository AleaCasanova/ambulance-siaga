<?php

namespace App\Filament\Operator\Pages;

use App\Filament\Operator\Resources\PemesananResource;
use App\Models\Ambulans;
use App\Models\Pemesanan;
use App\Models\RumahSakit;
use App\Models\Supir;
use App\Services\TrackingService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use UnitEnum;

class LiveMonitoringPage extends Page
{
    protected static ?string $slug = 'radar-monitoring';

    protected static string | UnitEnum | null $navigationGroup = 'Operasional Darurat';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationLabel = 'Radar Live Monitoring';

    protected static ?string $title = 'Radar Live Monitoring';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.operator.pages.live-monitoring';

    /**
     * @return array<string, mixed>
     */
    public function getMonitoringData(): array
    {
        $activeOrders = Pemesanan::with(['user', 'supir.user', 'ambulans', 'rumahSakit', 'latestTracking'])
            ->whereIn('status', [
                'menunggu',
                'menunggu_konfirmasi_supir',
                'diproses',
                'menuju_lokasi',
                'membawa_pasien',
            ])
            ->get();

        $trackingService = app(TrackingService::class);
        $stalledAlerts = [];

        foreach ($activeOrders as $ao) {
            $eval = $trackingService->evaluateDriverMovementAlert($ao);
            if ($eval['is_alert']) {
                $rawPhone = preg_replace('/[^0-9]/', '', (string) ($ao->supir?->no_wa ?: $ao->supir?->user?->phone));
                if (str_starts_with($rawPhone, '0')) {
                    $rawPhone = '62' . substr($rawPhone, 1);
                }

                $idleMinutes = max(1, (int) floor(($eval['idle_seconds'] ?? 0) / 60));
                $driverName = $ao->supir?->user?->name ?? 'Pengemudi';

                $stalledAlerts[] = [
                    'order_id' => $ao->id,
                    'kode_order' => $ao->kode_order,
                    'kode_ambulans' => $ao->ambulans?->kode_ambulans ?? 'AMB',
                    'supir_name' => $driverName,
                    'pasien' => $ao->nama_pasien,
                    'idle_minutes' => $idleMinutes,
                    'reason_label' => $eval['reason'] === 'belum_berangkat' ? 'Belum Berangkat' : 'Berhenti di Jalan',
                    'wa_url' => $rawPhone ? "https://wa.me/{$rawPhone}?text=" . rawurlencode("Halo {$driverName}, pantauan Dispatch untuk Order #{$ao->kode_order} terdeteksi belum bergerak selama {$idleMinutes} menit. Mohon konfirmasi posisi penjemputan.") : null,
                ];
            }
        }

        $allSupirs = Supir::with('user')->get();
        $rumahSakits = RumahSakit::all();
        $availableAmbulancesCount = Ambulans::where('status', 'Tersedia')->count();

        $activeBySupirId = $activeOrders
            ->whereNotNull('supir_id')
            ->keyBy('supir_id');

        $markers = [];

        foreach ($rumahSakits as $rs) {
            $markers[] = [
                'type' => 'rumahsakit',
                'id' => $rs->id,
                'nama' => $rs->nama,
                'alamat' => $rs->alamat,
                'telepon' => $rs->telepon,
                'kapasitas' => $rs->kapasitas_igd,
                'lat' => (float) $rs->lat,
                'lng' => (float) $rs->lng,
            ];
        }

        foreach ($allSupirs as $supir) {
            $activeOrder = $activeBySupirId->get($supir->id);
            $lat = $activeOrder?->latestTracking
                ? (float) $activeOrder->latestTracking->lat
                : (float) ($supir->lokasi_terakhir_lat ?? -7.7188);
            $lng = $activeOrder?->latestTracking
                ? (float) $activeOrder->latestTracking->lng
                : (float) ($supir->lokasi_terakhir_lng ?? 109.0159);

            $markers[] = [
                'type' => 'ambulans',
                'id' => $supir->id,
                'kode' => $activeOrder?->ambulans?->kode_ambulans ?? $supir->ambulans?->kode_ambulans ?? 'AMB',
                'supir' => $supir->user?->name ?? 'Driver',
                'phone' => $supir->no_wa ?? $supir->user?->phone ?? '-',
                'status_online' => (bool) $supir->status_online,
                'lat' => $lat,
                'lng' => $lng,
            ];
        }

        foreach ($activeOrders as $ao) {
            $markers[] = [
                'type' => 'darurat',
                'id' => $ao->id,
                'kode' => $ao->kode_order,
                'pasien' => $ao->nama_pasien,
                'kondisi' => $ao->kondisi_pasien,
                'prioritas' => strtoupper($ao->prioritas ?: 'TINGGI'),
                'status' => $ao->status_label,
                'lat' => (float) $ao->jemput_lat,
                'lng' => (float) $ao->jemput_lng,
            ];
        }

        return [
            'markers' => $markers,
            'pendingOrdersCount' => $activeOrders->where('status', 'menunggu')->count(),
            'activeOrdersCount' => $activeOrders->count(),
            'onlineSupirsCount' => $allSupirs->where('status_online', true)->count(),
            'availableAmbulancesCount' => $availableAmbulancesCount,
            'stalledAlerts' => $stalledAlerts,
        ];
    }

    public function refreshMarkers(): void
    {
        $data = $this->getMonitoringData();

        $this->dispatch('filament-radar-updated', markers: $data['markers']);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('antreanPesanan')
                ->label('Antrean Pesanan')
                ->icon('heroicon-o-queue-list')
                ->color('gray')
                ->url(fn (): string => PemesananResource::getUrl('index')),
            Action::make('segarkanRadar')
                ->label('Segarkan Radar')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->action('refreshMarkers'),
        ];
    }
}

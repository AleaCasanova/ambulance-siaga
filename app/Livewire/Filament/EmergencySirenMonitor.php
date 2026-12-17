<?php

namespace App\Livewire\Filament;

use App\Filament\Operator\Resources\PemesananResource;
use App\Models\Pemesanan;
use Filament\Facades\Filament;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EmergencySirenMonitor extends Component
{
    public ?int $lastPendingOrderId = null;

    public int $pendingCount = 0;

    public string $targetUrl = '/operator/pesanan-darurat';

    public function mount(): void
    {
        $user = auth()->user();

        if ($user && ($user->isAdmin() || $user->isOperator())) {
            $latest = Pemesanan::where('status', 'menunggu')->latest('id')->first();
            $this->lastPendingOrderId = $latest?->id;
            $this->pendingCount = Pemesanan::where('status', 'menunggu')->count();
        }

        $this->targetUrl = $this->resolveTargetUrl();
    }

    protected function resolveTargetUrl(): string
    {
        $panel = Filament::getCurrentPanel();

        if ($panel && in_array($panel->getId(), ['admin', 'operator'], true)) {
            return PemesananResource::getUrl('index', panel: $panel->getId());
        }

        return url('/operator/pesanan-darurat');
    }

    public function render(): View
    {
        $user = auth()->user();
        $this->targetUrl = $this->resolveTargetUrl();

        if ($user && ($user->isAdmin() || $user->isOperator())) {
            $latestPending = Pemesanan::where('status', 'menunggu')->latest('id')->first();
            $currentPendingCount = Pemesanan::where('status', 'menunggu')->count();

            if ($latestPending && ($this->lastPendingOrderId === null || $latestPending->id > $this->lastPendingOrderId)) {
                $this->lastPendingOrderId = $latestPending->id;
                $this->pendingCount = $currentPendingCount;

                $this->dispatch(
                    'filament-emergency-siren',
                    orderId: $latestPending->id,
                    kodeOrder: $latestPending->kode_order,
                    namaPasien: $latestPending->nama_pasien,
                    lokasiJemput: $latestPending->lokasi_jemput,
                    kondisi: $latestPending->kondisi_pasien,
                    targetUrl: $this->targetUrl,
                    pendingCount: $currentPendingCount,
                );
            } else {
                $this->pendingCount = $currentPendingCount;
                if (! $latestPending) {
                    $this->lastPendingOrderId = null;
                }
            }
        }

        return view('livewire.filament.emergency-siren-monitor');
    }
}

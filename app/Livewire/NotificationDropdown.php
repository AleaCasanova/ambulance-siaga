<?php

namespace App\Livewire;

use App\Models\Notifikasi;
use App\Models\Pemesanan;
use Livewire\Component;

class NotificationDropdown extends Component
{
    public $isDark = false;
    public ?int $lastPendingOrderId = null;
    public int $pendingCount = 0;

    public function mount($isDark = false)
    {
        $this->isDark = $isDark;
        $user = auth()->user();
        if ($user && ($user->isAdmin() || $user->isOperator() || $user->isSupir())) {
            $latest = Pemesanan::where('status', 'menunggu')->latest('id')->first();
            $this->lastPendingOrderId = $latest?->id;
            $this->pendingCount = Pemesanan::where('status', 'menunggu')->count();
        }
    }

    public function markAsRead($id)
    {
        $notif = Notifikasi::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($notif) {
            $notif->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

            if ($notif->url) {
                return redirect()->to($notif->url);
            }
        }
    }

    public function markAllAsRead()
    {
        Notifikasi::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    public function render()
    {
        $user = auth()->user();
        $userId = $user?->id;

        $unreadCount = $userId ? Notifikasi::where('user_id', $userId)
            ->where('is_read', false)
            ->count() : 0;

        $notifications = $userId ? Notifikasi::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get() : collect();

        // Deteksi order darurat baru jika user adalah Admin, Operator, atau Supir Aktif
        if ($user && ($user->isAdmin() || $user->isOperator() || ($user->isSupir() && $user->supir?->status_online))) {
            $latestPending = Pemesanan::where('status', 'menunggu')->latest('id')->first();
            $currentPendingCount = Pemesanan::where('status', 'menunggu')->count();

            // Jika ada order baru masuk yang belum di-alert
            if ($latestPending && ($this->lastPendingOrderId === null || $latestPending->id > $this->lastPendingOrderId)) {
                $this->lastPendingOrderId = $latestPending->id;
                $this->pendingCount = $currentPendingCount;

                $targetUrl = $user->isSupir()
                    ? route('supir.tugas.index')
                    : ($user->isAdmin()
                        ? route('filament.admin.resources.pesanan-darurat.index')
                        : route('filament.operator.resources.pesanan-darurat.index'));

                $this->dispatch('emergency-alert-triggered', [
                    'orderId' => $latestPending->id,
                    'kodeOrder' => $latestPending->kode_order,
                    'namaPasien' => $latestPending->nama_pasien,
                    'lokasiJemput' => $latestPending->lokasi_jemput,
                    'kondisi' => $latestPending->kondisi_pasien,
                    'targetUrl' => $targetUrl,
                    'pendingCount' => $currentPendingCount,
                ]);
            } else {
                $this->pendingCount = $currentPendingCount;
                if (!$latestPending) {
                    $this->lastPendingOrderId = null;
                }
            }
        }

        return view('livewire.notification-dropdown', [
            'unreadCount' => $unreadCount,
            'notifications' => $notifications,
            'pendingCount' => $this->pendingCount,
        ]);
    }
}

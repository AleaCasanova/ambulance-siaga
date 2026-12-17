<?php

namespace App\Livewire\Masyarakat;

use Livewire\Component;
use App\Models\Donasi as DonasiModel;

class Donasi extends Component
{
    // Form Donasi
    public $sapaan = 'Bapak';
    public $nama;
    public $isAnonim = false;
    public $email;
    public $whatsapp;
    public $pesan;
    public $nominal = 100000;
    public $nominalLainnya;

    // State Modal
    public $showAllDonaturModal = false;

    public function updatedIsAnonim($value)
    {
        if ($value) {
            $this->nama = 'Hamba Allah';
        } else {
            $this->nama = '';
        }
    }

    public function toggleAllDonaturModal()
    {
        $this->showAllDonaturModal = !$this->showAllDonaturModal;
    }

    public function kirimDonasi()
    {
        $this->validate([
            'nama' => 'required',
            'nominal' => 'required',
        ]);

        $nominalDonasi = $this->nominal == 'lainnya' ? $this->nominalLainnya : $this->nominal;

        if (!$nominalDonasi || $nominalDonasi < 10000) {
            $this->addError('nominal', 'Minimal donasi adalah Rp 10.000');
            return;
        }

        $donasi = DonasiModel::create([
            'nama' => $this->nama,
            'is_anonim' => $this->isAnonim,
            'email' => $this->email,
            'whatsapp' => $this->whatsapp,
            'pesan' => $this->pesan,
            'nominal' => $nominalDonasi,
            'status' => 'pending',
        ]);

        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = array(
            'transaction_details' => array(
                'order_id' => $donasi->id,
                'gross_amount' => $nominalDonasi,
            ),
            'customer_details' => array(
                'first_name' => $this->nama,
                'email' => $this->email ?? 'donatur@example.com',
                'phone' => $this->whatsapp,
            ),
        );

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $donasi->update(['snap_token' => $snapToken]);
            
            $this->dispatch('snap-token-created', token: $snapToken);
        } catch (\Exception $e) {
            $this->addError('nominal', 'Terjadi kesalahan saat menghubungi Midtrans: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $donaturList = DonasiModel::where('status', 'success')
            ->latest()
            ->take(12)
            ->get();

        $allDonaturList = $this->showAllDonaturModal
            ? DonasiModel::where('status', 'success')->latest()->get()
            : collect();

        $totalDonasi = DonasiModel::where('status', 'success')->sum('nominal');
        $totalDonaturCount = DonasiModel::where('status', 'success')->count();

        return view('livewire.masyarakat.donasi', [
            'donaturList' => $donaturList,
            'allDonaturList' => $allDonaturList,
            'totalDonasi' => $totalDonasi,
            'totalDonaturCount' => $totalDonaturCount,
        ])->layout('layouts.blank');
    }
}

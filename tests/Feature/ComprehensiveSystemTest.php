<?php

namespace Tests\Feature;

use App\Models\Ambulans;
use App\Models\Pemesanan;
use App\Models\RumahSakit;
use App\Models\Supir;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComprehensiveSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_all_admin_submodules_load_without_errors(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();

        $routes = [
            'filament.admin.pages.dashboard',
            'filament.admin.pages.radar-monitoring',
            'filament.admin.resources.pengguna.index',
            'filament.admin.resources.armada-ambulans.index',
            'filament.admin.resources.jadwal-supir.index',
            'filament.admin.resources.rumah-sakit.index',
            'filament.admin.pages.laporan-operasional',
            'filament.admin.resources.donasi-operasional.index',
            'filament.admin.resources.pesanan-darurat.index',
            'filament.admin.resources.log-aktivitas.index',
            'filament.admin.pages.pengaturan-aplikasi',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($admin)->get(route($route));
            $this->assertEquals(200, $response->status(), "Route {$route} failed with status {$response->status()}");
        }

        // Test Laporan PDF Export endpoint
        $pdfResponse = $this->actingAs($admin)->get(route('admin.laporan.export.pdf'));
        $pdfResponse->assertSuccessful();
    }

    public function test_all_operator_submodules_load_without_errors(): void
    {
        $operator = User::whereHas('role', fn ($q) => $q->where('name', 'operator'))->firstOrFail();

        $routes = [
            'filament.operator.pages.dashboard',
            'filament.operator.resources.pesanan-darurat.index',
            'filament.operator.pages.radar-monitoring',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($operator)->get(route($route));
            $this->assertEquals(200, $response->status(), "Route {$route} failed with status {$response->status()}");
        }
    }

    public function test_all_supir_submodules_load_without_errors(): void
    {
        $supirUser = User::whereHas('role', fn ($q) => $q->where('name', 'supir'))->firstOrFail();
        $order = Pemesanan::first();

        $routes = [
            'supir.dashboard',
            'supir.tugas.index',
            'supir.riwayat.index',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($supirUser)->get(route($route));
            $this->assertEquals(200, $response->status(), "Route {$route} failed with status {$response->status()}");
        }

        // Perjalanan aktif can return 200 (no trip) or 302 (redirect to active trip)
        $perjalananResponse = $this->actingAs($supirUser)->get(route('supir.perjalanan.aktif'));
        $this->assertTrue(in_array($perjalananResponse->status(), [200, 302]));

        if ($order) {
            $showResponse = $this->actingAs($supirUser)->get(route('supir.orders.show', $order->id));
            $this->assertEquals(200, $showResponse->status());
        }
    }

    public function test_all_mitra_submodules_load_without_errors(): void
    {
        $this->withoutExceptionHandling();
        $mitra = User::whereHas('role', fn ($q) => $q->where('name', 'mitra'))->firstOrFail();

        $routes = [
            'filament.mitra.pages.dashboard',
            'filament.mitra.resources.armada-ambulans.index',
            'filament.mitra.resources.pengemudi-mitra.index',
            'filament.mitra.resources.riwayat-pesanan.index',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($mitra)->get(route($route));
            $this->assertEquals(200, $response->status(), "Route {$route} failed with status {$response->status()}");
        }
    }

    public function test_all_masyarakat_public_and_authenticated_features(): void
    {
        $masyarakat = User::whereHas('role', fn ($q) => $q->where('name', 'masyarakat'))->firstOrFail();
        $order = Pemesanan::first();

        // Public routes
        $this->get(route('masyarakat.info'))->assertStatus(200);
        $this->get(route('masyarakat.order.create'))->assertStatus(200);
        $this->get(route('donasi'))->assertStatus(200);
        $this->get(route('mitra.pengemudi'))->assertStatus(200);
        $this->get(route('mitra.armada'))->assertStatus(200);

        if ($order) {
            $this->get(route('masyarakat.tracking', $order->id))->assertStatus(200);
        }

        // Authenticated routes
        $this->actingAs($masyarakat)->get(route('masyarakat.dashboard'))->assertStatus(200);
        $this->actingAs($masyarakat)->get(route('masyarakat.order.index'))->assertStatus(200);
    }

    public function test_emergency_siren_event_dispatched_when_new_order_is_pending(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        
        $component = \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\NotificationDropdown::class);

        // New emergency order arrives while operator is active on screen
        $pendingOrder = Pemesanan::create([
            'kode_order' => 'AMB-TEST-ALERT',
            'nama_pasien' => 'Pasien Darurat Uji',
            'lokasi_jemput' => 'Jl. Uji Sirine No. 1',
            'jemput_lat' => -7.7188,
            'jemput_lng' => 109.0159,
            'status' => 'menunggu',
            'waktu_pesan' => now(),
        ]);

        $component->call('$refresh')
            ->assertDispatched('emergency-alert-triggered');
    }

    public function test_kuitansi_donasi_loads_successfully(): void
    {
        $donasi = \App\Models\Donasi::create([
            'nama' => 'H. Ahmad Fauzi',
            'is_anonim' => false,
            'email' => 'ahmad.fauzi@example.com',
            'whatsapp' => '081234567890',
            'pesan' => 'Mohon doa untuk kelancaran usaha dan kesehatan keluarga.',
            'nominal' => 1500000,
            'status' => 'success',
        ]);

        $response = $this->get(route('donasi.kuitansi', $donasi->id));
        $response->assertStatus(200);
        $response->assertSee('BUKTI SETOR DONASI');
        $response->assertSee('H. Ahmad Fauzi');
        $response->assertSee('1.500.000');
        $response->assertSee('Satu Juta Lima Ratus Ribu Rupiah');
    }
}

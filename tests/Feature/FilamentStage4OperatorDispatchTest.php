<?php

namespace Tests\Feature;

use App\Filament\Operator\Pages\LiveMonitoringPage;
use App\Filament\Operator\Resources\PemesananResource\Pages\CreatePemesanan;
use App\Filament\Operator\Resources\PemesananResource\Pages\ListPemesanans;
use App\Livewire\Filament\EmergencySirenMonitor;
use App\Models\Ambulans;
use App\Models\Pemesanan;
use App\Models\RumahSakit;
use App\Models\Supir;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentStage4OperatorDispatchTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $operator;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::whereHas('role', fn ($q) => $q->where('name', 'operator'))->firstOrFail();
        $this->admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
    }

    public function test_operator_dispatch_and_monitoring_pages_render_with_200(): void
    {
        $this->actingAs($this->operator);
        Filament::setCurrentPanel(Filament::getPanel('operator'));

        foreach ([
            '/operator',
            '/operator/pesanan-darurat',
            '/operator/pesanan-darurat/create',
            '/operator/radar-monitoring',
        ] as $url) {
            $response = $this->actingAs($this->operator)->get($url);
            $this->assertEquals(200, $response->status(), "Operator page [{$url}] failed with status {$response->status()}");
        }
    }

    public function test_admin_shared_dispatch_and_monitoring_pages_render_with_200(): void
    {
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        foreach ([
            '/admin/pesanan-darurat',
            '/admin/pesanan-darurat/create',
            '/admin/radar-monitoring',
        ] as $url) {
            $response = $this->actingAs($this->admin)->get($url);
            $this->assertEquals(200, $response->status(), "Admin shared dispatch page [{$url}] failed with status {$response->status()}");
        }
    }

    public function test_operator_hotline_order_dispatch_priority_and_cancellation_flow(): void
    {
        $this->actingAs($this->operator);
        Filament::setCurrentPanel(Filament::getPanel('operator'));

        $rs = RumahSakit::firstOrFail();

        Livewire::test(CreatePemesanan::class)
            ->fillForm([
                'nama_pasien' => 'Pasien Hotline Uji',
                'usia_pasien' => '52 Tahun',
                'no_hp_kontak' => '081288889999',
                'prioritas' => 'sedang',
                'keperluan_penggunaan' => 'IGD Darurat',
                'kondisi_pasien' => 'Sesak nafas mendadak',
                'lokasi_jemput' => 'Jl. Ahmad Yani No. 12 Cilacap',
                'jemput_lat' => -7.7188,
                'jemput_lng' => 109.0159,
                'rumah_sakit_id' => $rs->id,
                'catatan_tambahan' => 'Butuh tabung oksigen',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $order = Pemesanan::where('nama_pasien', 'Pasien Hotline Uji')->firstOrFail();
        $this->assertStringStartsWith('AMB-ORD-', $order->kode_order);
        $this->assertEquals('menunggu', $order->status);
        $this->assertEquals('sedang', $order->prioritas);
        $this->assertDatabaseHas('status_perjalanan', [
            'pemesanan_id' => $order->id,
            'status' => 'menunggu',
        ]);

        // Pastikan supir & ambulans siaga siap di-dispatch
        $ambulans = Ambulans::where('status', 'Tersedia')->firstOrFail();
        $supir = Supir::where('status_online', true)->firstOrFail();

        // Pastikan supir tidak punya trip aktif dari seeder yang memblokir
        Pemesanan::where('supir_id', $supir->id)
            ->whereIn('status', ['diproses', 'menuju_lokasi', 'membawa_pasien'])
            ->update(['status' => 'selesai']);

        $listComponent = Livewire::test(ListPemesanans::class);

        $listComponent->callAction(
            TestAction::make('dispatch')->table($order),
            data: [
                'ambulans_id' => $ambulans->id,
                'supir_id' => $supir->id,
            ]
        );

        $order->refresh();
        $this->assertEquals('menunggu_konfirmasi_supir', $order->status);
        $this->assertEquals($ambulans->id, $order->ambulans_id);
        $this->assertEquals($supir->id, $order->supir_id);
        $this->assertEquals($this->operator->id, $order->dispatcher_id);
        $this->assertNotNull($order->waktu_respon);
        $this->assertEquals('Ditugaskan', $ambulans->fresh()->status);

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $supir->user_id,
            'title' => 'Tugas Darurat Baru Masuk',
        ]);

        // Uji ubah prioritas
        $listComponent->callAction(
            TestAction::make('ubahPrioritas')->table($order),
            data: ['prioritas' => 'tinggi']
        );
        $this->assertEquals('tinggi', $order->fresh()->prioritas);

        // Uji pembatalan dengan alasan -> status ambulans harus kembali Tersedia
        $listComponent->callAction(
            TestAction::make('batalkan')->table($order),
            data: ['cancel_reason' => 'Pasien membatalkan permintaan karena sudah diantar keluarga']
        );

        $this->assertEquals('dibatalkan', $order->fresh()->status);
        $this->assertEquals('Tersedia', $ambulans->fresh()->status);
    }

    public function test_live_monitoring_page_builds_markers_and_dispatches_refresh_event(): void
    {
        $this->actingAs($this->operator);
        Filament::setCurrentPanel(Filament::getPanel('operator'));

        Pemesanan::create([
            'kode_order' => 'AMB-RADAR-001',
            'nama_pasien' => 'Pasien Radar Uji',
            'kondisi_pasien' => 'Kecelakaan lalu lintas',
            'lokasi_jemput' => 'Simpang Empat Cilacap',
            'jemput_lat' => -7.7195,
            'jemput_lng' => 109.0165,
            'status' => 'menunggu',
            'prioritas' => 'tinggi',
            'waktu_pesan' => now(),
        ]);

        $component = Livewire::test(LiveMonitoringPage::class);
        $data = $component->instance()->getMonitoringData();

        $types = collect($data['markers'])->pluck('type')->unique()->all();
        $this->assertContains('rumahsakit', $types);
        $this->assertContains('ambulans', $types);
        $this->assertContains('darurat', $types);
        $this->assertGreaterThanOrEqual(1, $data['pendingOrdersCount']);

        $component->call('refreshMarkers')
            ->assertDispatched('filament-radar-updated');
    }

    public function test_emergency_siren_monitor_dispatches_alert_on_new_pending_order(): void
    {
        $this->actingAs($this->operator);
        Filament::setCurrentPanel(Filament::getPanel('operator'));

        $component = Livewire::test(EmergencySirenMonitor::class);

        Pemesanan::create([
            'kode_order' => 'AMB-SIREN-999',
            'nama_pasien' => 'Pasien Sirine Filament',
            'kondisi_pasien' => 'Serangan jantung',
            'lokasi_jemput' => 'Jl. S. Parman Cilacap',
            'jemput_lat' => -7.7210,
            'jemput_lng' => 109.0180,
            'status' => 'menunggu',
            'prioritas' => 'tinggi',
            'waktu_pesan' => now(),
        ]);

        $component->call('$refresh')
            ->assertDispatched(
                'filament-emergency-siren',
                kodeOrder: 'AMB-SIREN-999',
                namaPasien: 'Pasien Sirine Filament',
            );
    }
}

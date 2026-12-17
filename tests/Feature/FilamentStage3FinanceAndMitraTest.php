<?php

namespace Tests\Feature;

use App\Filament\Admin\Pages\LaporanPage;
use App\Filament\Admin\Resources\DonasiResource\Pages\CreateDonasi;
use App\Filament\Admin\Resources\DonasiResource\Pages\ListDonasis;
use App\Filament\Mitra\Resources\AmbulansResource\Pages\CreateAmbulans as MitraCreateAmbulans;
use App\Filament\Mitra\Resources\AmbulansResource\Pages\EditAmbulans as MitraEditAmbulans;
use App\Filament\Mitra\Resources\OrderResource as MitraOrderResource;
use App\Filament\Mitra\Resources\OrderResource\Pages\ListOrders as MitraListOrders;
use App\Filament\Mitra\Resources\SupirResource\Pages\CreateSupir as MitraCreateSupir;
use App\Filament\Mitra\Resources\SupirResource\Pages\EditSupir as MitraEditSupir;
use App\Filament\Mitra\Resources\SupirResource\Pages\ListSupirs as MitraListSupirs;
use App\Models\Ambulans;
use App\Models\Donasi;
use App\Models\Mitra;
use App\Models\Pemesanan;
use App\Models\Role;
use App\Models\Supir;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Tests\TestCase;

class FilamentStage3FinanceAndMitraTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $admin;

    protected User $mitraUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        $this->mitraUser = User::whereHas('role', fn ($q) => $q->where('name', 'mitra'))->firstOrFail();
    }

    public function test_admin_dashboard_and_finance_pages_render_with_200(): void
    {
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        foreach ([
            '/admin',
            '/admin/donasi-operasional',
            '/admin/donasi-operasional/create',
            '/admin/laporan-operasional',
        ] as $url) {
            $response = $this->actingAs($this->admin)->get($url);
            $this->assertEquals(200, $response->status(), "Admin page [{$url}] failed with status {$response->status()}");
        }
    }

    public function test_admin_can_manage_donasi_export_csv_and_view_kuitansi_link(): void
    {
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateDonasi::class)
            ->fillForm([
                'nama' => 'Hamba Dermawan Filament',
                'is_anonim' => false,
                'email' => 'dermawan@example.com',
                'whatsapp' => '081211112222',
                'nominal' => 500000,
                'status' => 'settlement',
                'pesan' => 'Semoga bermanfaat untuk operasional ambulans.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $donasi = Donasi::where('nama', 'Hamba Dermawan Filament')->firstOrFail();

        $component = Livewire::test(ListDonasis::class);
        $component->assertActionVisible(TestAction::make('kuitansi')->table($donasi));

        $instance = $component->instance();
        $csvResponse = $instance->exportCsv();
        $this->assertInstanceOf(StreamedResponse::class, $csvResponse);

        ob_start();
        $csvResponse->sendContent();
        $csvOutput = ob_get_clean();

        $this->assertStringContainsString('Hamba Dermawan Filament', $csvOutput);
        $this->assertStringContainsString('ID Transaksi', $csvOutput);
    }

    public function test_admin_laporan_page_rekap_status_update_and_exports_work(): void
    {
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $order = Pemesanan::create([
            'kode_order' => 'AMB-LAP-001',
            'nama_pasien' => 'Pasien Laporan Uji',
            'lokasi_jemput' => 'Jl. Laporan No. 1',
            'jemput_lat' => -7.7188,
            'jemput_lng' => 109.0159,
            'status' => 'menunggu',
            'prioritas' => 'darurat',
            'waktu_pesan' => now()->subMinutes(10),
            'waktu_respon' => now()->subMinutes(5),
        ]);

        $laporanLivewire = Livewire::test(LaporanPage::class);
        $rekap = $laporanLivewire->instance()->getRekap();

        $this->assertGreaterThanOrEqual(1, $rekap['total']);
        $this->assertGreaterThanOrEqual(1, $rekap['darurat_count']);

        $laporanLivewire->callAction(
            TestAction::make('ubahStatus')->table($order),
            data: ['status' => 'selesai']
        );

        $this->assertEquals('selesai', $order->fresh()->status);

        $this->actingAs($this->admin)->get(route('admin.laporan.export.pdf'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.laporan.export.excel'))->assertStatus(200);
    }

    public function test_mitra_panel_pages_render_and_isolate_ambulans_by_mitra(): void
    {
        $this->actingAs($this->mitraUser);
        Filament::setCurrentPanel(Filament::getPanel('mitra'));

        foreach ([
            '/mitra',
            '/mitra/armada-ambulans',
            '/mitra/armada-ambulans/create',
            '/mitra/pengemudi-mitra',
            '/mitra/pengemudi-mitra/create',
            '/mitra/riwayat-pesanan',
        ] as $url) {
            $response = $this->actingAs($this->mitraUser)->get($url);
            $this->assertEquals(200, $response->status(), "Mitra page [{$url}] failed with status {$response->status()}");
        }

        $mitra = Mitra::resolveForUser($this->mitraUser);

        Livewire::test(MitraCreateAmbulans::class)
            ->fillForm([
                'kode_ambulans' => 'amb-mtr-01',
                'plat_nomor' => 'r 1010 mtr',
                'jenis_ambulans' => 'Ambulans Gawat Darurat (AGD)',
                'status' => 'Tersedia',
                'kapasitas_medis' => '1 Pasien + 2 Pendamping',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $ownAmbulans = Ambulans::where('kode_ambulans', 'AMB-MTR-01')->firstOrFail();
        $this->assertEquals($mitra->id, $ownAmbulans->mitra_id);
        $this->assertEquals('R 1010 MTR', $ownAmbulans->plat_nomor);

        Livewire::test(MitraEditAmbulans::class, ['record' => $ownAmbulans->getRouteKey()])
            ->fillForm([
                'status' => 'Perawatan',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('Perawatan', $ownAmbulans->fresh()->status);

        // Armada milik Pusat (mitra_id = null) atau Mitra lain tidak boleh bisa diakses/diedit Mitra ini
        $pusatAmbulans = Ambulans::whereNull('mitra_id')->firstOrFail();
        $otherMitraUser = User::create([
            'name' => 'Mitra Lain',
            'email' => 'mitra.lain@example.com',
            'password' => bcrypt('password'),
            'role_id' => Role::where('name', 'mitra')->firstOrFail()->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $otherMitra = Mitra::create([
            'user_id' => $otherMitraUser->id,
            'nama_mitra' => 'Mitra Kompetitor',
            'is_active' => true,
        ]);
        $otherAmbulans = Ambulans::create([
            'mitra_id' => $otherMitra->id,
            'kode_ambulans' => 'AMB-OTHER-01',
            'plat_nomor' => 'R 8888 OTH',
            'jenis_ambulans' => 'Ambulans Transport Medis',
            'status' => 'Tersedia',
        ]);

        $this->actingAs($this->mitraUser)->get("/mitra/armada-ambulans/{$pusatAmbulans->id}/edit")->assertStatus(404);
        $this->actingAs($this->mitraUser)->get("/mitra/armada-ambulans/{$otherAmbulans->id}/edit")->assertStatus(404);
    }

    public function test_mitra_can_register_edit_and_toggle_supir_and_view_only_own_orders(): void
    {
        $this->actingAs($this->mitraUser);
        Filament::setCurrentPanel(Filament::getPanel('mitra'));

        $mitra = Mitra::resolveForUser($this->mitraUser);

        Livewire::test(MitraCreateSupir::class)
            ->fillForm([
                'name' => 'Supir Mitra Satu',
                'email' => 'supir.mitra1@ambulancesiaga.org',
                'password' => 'password123',
                'no_wa' => '081377778888',
                'nomor_sim' => 'SIM-MTR-001',
                'nomor_stnk' => 'STNK-MTR-001',
                'plat_nomor' => 'R 2020 MTR',
                'merk_kendaraan' => 'Toyota Innova',
                'status_online' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $supirUser = User::where('email', 'supir.mitra1@ambulancesiaga.org')->firstOrFail();
        $supir = Supir::where('user_id', $supirUser->id)->firstOrFail();

        $this->assertEquals('supir', $supirUser->role?->name);
        $this->assertEquals($mitra->id, $supir->mitra_id);
        $this->assertTrue($supir->status_online);

        Livewire::test(MitraEditSupir::class, ['record' => $supir->getRouteKey()])
            ->fillForm([
                'name' => 'Supir Mitra Satu Updated',
                'no_wa' => '081399990000',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('Supir Mitra Satu Updated', $supirUser->fresh()->name);

        Livewire::test(MitraListSupirs::class)
            ->callAction(TestAction::make('toggleOnline')->table($supir));

        $this->assertFalse($supir->fresh()->status_online);

        // Test OrderResource isolation & read-only
        $this->assertFalse(MitraOrderResource::canCreate());

        $mitraAmbulans = Ambulans::create([
            'mitra_id' => $mitra->id,
            'kode_ambulans' => 'AMB-MTR-ORDER',
            'plat_nomor' => 'R 3030 MTR',
            'jenis_ambulans' => 'Ambulans Gawat Darurat (AGD)',
            'status' => 'Tersedia',
        ]);
        $pusatAmbulans = Ambulans::whereNull('mitra_id')->firstOrFail();

        $ownOrder = Pemesanan::create([
            'kode_order' => 'ORD-MTR-OWN',
            'ambulans_id' => $mitraAmbulans->id,
            'nama_pasien' => 'Pasien Mitra Sendiri',
            'lokasi_jemput' => 'Cilacap Tengah',
            'jemput_lat' => -7.7188,
            'jemput_lng' => 109.0159,
            'status' => 'selesai',
            'waktu_pesan' => now(),
        ]);

        $otherOrder = Pemesanan::create([
            'kode_order' => 'ORD-PUSAT-ONLY',
            'ambulans_id' => $pusatAmbulans->id,
            'nama_pasien' => 'Pasien Pusat Saja',
            'lokasi_jemput' => 'Cilacap Selatan',
            'jemput_lat' => -7.7288,
            'jemput_lng' => 109.0259,
            'status' => 'selesai',
            'waktu_pesan' => now(),
        ]);

        Livewire::test(MitraListOrders::class)
            ->assertCanSeeTableRecords([$ownOrder])
            ->assertCanNotSeeTableRecords([$otherOrder]);
    }
}

<?php

namespace Tests\Feature;

use App\Filament\Admin\Pages\SettingAplikasiPage;
use App\Filament\Admin\Resources\AmbulansResource\Pages\CreateAmbulans;
use App\Filament\Admin\Resources\AmbulansResource\Pages\EditAmbulans;
use App\Filament\Admin\Resources\JadwalSupirResource\Pages\CreateJadwalSupir;
use App\Filament\Admin\Resources\LogAktivitasResource;
use App\Filament\Admin\Resources\LogAktivitasResource\Pages\ListLogAktivitas;
use App\Filament\Admin\Resources\RumahSakitResource\Pages\CreateRumahSakit;
use App\Filament\Admin\Resources\UserResource\Pages\CreateUser;
use App\Filament\Admin\Resources\UserResource\Pages\ListUsers;
use App\Models\Ambulans;
use App\Models\JadwalSupir;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Role;
use App\Models\RumahSakit;
use App\Models\SettingAplikasi;
use App\Models\Supir;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminMasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_all_tahap_2_admin_pages_render_with_200(): void
    {
        $user = User::firstOrFail();
        $ambulans = Ambulans::firstOrFail();
        $rs = RumahSakit::firstOrFail();
        $supir = Supir::firstOrFail();

        $jadwal = JadwalSupir::first() ?? JadwalSupir::create([
            'supir_id' => $supir->id,
            'ambulans_id' => $ambulans->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '16:00',
            'status' => 'Aktif',
        ]);

        $urls = [
            '/admin/pengguna',
            '/admin/pengguna/create',
            "/admin/pengguna/{$user->id}/edit",
            '/admin/armada-ambulans',
            '/admin/armada-ambulans/create',
            "/admin/armada-ambulans/{$ambulans->id}/edit",
            '/admin/rumah-sakit',
            '/admin/rumah-sakit/create',
            "/admin/rumah-sakit/{$rs->id}/edit",
            '/admin/jadwal-supir',
            '/admin/jadwal-supir/create',
            "/admin/jadwal-supir/{$jadwal->id}/edit",
            '/admin/log-aktivitas',
            '/admin/pengaturan-aplikasi',
        ];

        foreach ($urls as $url) {
            $response = $this->actingAs($this->admin)->get($url);
            $this->assertEquals(200, $response->status(), "Admin Filament page [{$url}] failed with status {$response->status()}");
        }
    }

    public function test_admin_can_create_supir_user_with_relational_profile_and_toggle_active(): void
    {
        $supirRole = Role::where('name', 'supir')->firstOrFail();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Supir Filament Baru',
                'email' => 'supir.filament@ambulancesiaga.org',
                'phone' => '081233344455',
                'role_id' => $supirRole->id,
                'password' => 'rahasia123',
                'is_active' => false,
                'supir_data' => [
                    'no_wa' => '081233344455',
                    'merk_kendaraan' => 'Suzuki APV Ambulance',
                    'plat_nomor' => 'R 7788 ZZ',
                    'nomor_sim' => 'SIM-FILAMENT-01',
                    'nomor_stnk' => 'STNK-FILAMENT-01',
                    'status_online' => false,
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $createdUser = User::where('email', 'supir.filament@ambulancesiaga.org')->firstOrFail();
        $this->assertNotNull($createdUser->email_verified_at);
        $this->assertFalse($createdUser->is_active);
        $this->assertDatabaseHas('supir', [
            'user_id' => $createdUser->id,
            'plat_nomor' => 'R 7788 ZZ',
            'nomor_sim' => 'SIM-FILAMENT-01',
        ]);

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('toggleActive')->table($createdUser));

        $this->assertTrue($createdUser->fresh()->is_active);
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $createdUser->id,
            'title' => 'Akun Anda Telah Diaktifkan!',
        ]);
    }

    public function test_admin_can_create_and_edit_ambulans(): void
    {
        Livewire::test(CreateAmbulans::class)
            ->fillForm([
                'kode_ambulans' => 'amb-fil-99',
                'plat_nomor' => 'r 9999 fil',
                'jenis_ambulans' => 'Ambulans Gawat Darurat (AGD)',
                'status' => 'Tersedia',
                'perlengkapan_medis' => 'Oksigen, Stretcher',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $ambulans = Ambulans::where('kode_ambulans', 'AMB-FIL-99')->firstOrFail();
        $this->assertEquals('R 9999 FIL', $ambulans->plat_nomor);

        Livewire::test(EditAmbulans::class, ['record' => $ambulans->getRouteKey()])
            ->fillForm([
                'status' => 'Perawatan',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('Perawatan', $ambulans->fresh()->status);
    }

    public function test_admin_can_create_rumah_sakit(): void
    {
        Livewire::test(CreateRumahSakit::class)
            ->fillForm([
                'nama' => 'RSUD Filament Cilacap',
                'alamat' => 'Jl. Jend. Gatot Subroto No. 99',
                'telepon' => '0282-555999',
                'kapasitas_igd' => 'Tersedia 24 Jam',
                'lat' => -7.72123,
                'lng' => 109.01987,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('rumah_sakit', [
            'nama' => 'RSUD Filament Cilacap',
            'telepon' => '0282-555999',
        ]);
    }

    public function test_admin_can_create_jadwal_supir(): void
    {
        $supir = Supir::firstOrFail();
        $ambulans = Ambulans::firstOrFail();

        Livewire::test(CreateJadwalSupir::class)
            ->fillForm([
                'supir_id' => $supir->id,
                'ambulans_id' => $ambulans->id,
                'hari' => 'Sabtu',
                'jam_mulai' => '07:00',
                'jam_selesai' => '15:00',
                'status' => 'Cuti',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('jadwal_supir', [
            'supir_id' => $supir->id,
            'ambulans_id' => $ambulans->id,
            'hari' => 'Sabtu',
            'status' => 'Cuti',
        ]);
    }

    public function test_log_aktivitas_is_read_only_and_supports_clear_all(): void
    {
        $this->assertFalse(LogAktivitasResource::canCreate());

        LogAktivitas::create([
            'user_id' => $this->admin->id,
            'activity' => 'TEST_LOG',
            'module' => 'Testing',
            'description' => 'Catatan pengujian audit log',
            'ip_address' => '127.0.0.1',
        ]);

        $this->assertGreaterThan(0, LogAktivitas::count());

        Livewire::test(ListLogAktivitas::class)
            ->callAction('clearAllLogs');

        $this->assertEquals(0, LogAktivitas::count());
    }

    public function test_admin_can_update_and_reset_setting_aplikasi(): void
    {
        Livewire::test(SettingAplikasiPage::class)
            ->fillForm([
                'nama_organisasi' => 'Ambulans Siaga Cilacap',
                'telepon_darurat' => '0811-9988-7766',
                'jam_operasional' => '24/7 Nonstop',
                'default_lat' => '-7.6000',
                'default_lng' => '109.1000',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('Ambulans Siaga Cilacap', SettingAplikasi::getVal('nama_organisasi'));
        $this->assertEquals('0811-9988-7766', SettingAplikasi::getVal('telepon_darurat'));
        $this->assertEquals('24/7 Nonstop', SettingAplikasi::getVal('jam_operasional'));

        Livewire::test(SettingAplikasiPage::class)
            ->callAction('resetCilacap')
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('-7.7188', SettingAplikasi::getVal('default_lat'));
        $this->assertEquals('109.0159', SettingAplikasi::getVal('default_lng'));
    }
}

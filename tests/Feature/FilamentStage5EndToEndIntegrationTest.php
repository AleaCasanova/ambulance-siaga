<?php

namespace Tests\Feature;

use App\Filament\Admin\Pages\LaporanPage;
use App\Filament\Operator\Resources\PemesananResource\Pages\ListPemesanans;
use App\Models\Ambulans;
use App\Models\Notifikasi;
use App\Models\Pemesanan;
use App\Models\RumahSakit;
use App\Models\Supir;
use App\Models\User;
use App\Services\PemesananService;
use App\Services\RatingService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentStage5EndToEndIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_smart_dashboard_redirects_all_five_roles_accurately(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        $operator = User::whereHas('role', fn ($q) => $q->where('name', 'operator'))->firstOrFail();
        $mitra = User::whereHas('role', fn ($q) => $q->where('name', 'mitra'))->firstOrFail();
        $supir = User::whereHas('role', fn ($q) => $q->where('name', 'supir'))->firstOrFail();
        $masyarakat = User::whereHas('role', fn ($q) => $q->where('name', 'masyarakat'))->firstOrFail();

        foreach ([$admin, $operator, $mitra, $supir, $masyarakat] as $user) {
            if (! $user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }
        }

        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin');

        session()->flush();
        $this->actingAs($operator)->get('/dashboard')->assertRedirect('/operator');

        session()->flush();
        $this->actingAs($mitra)->get('/dashboard')->assertRedirect('/mitra');

        session()->flush();
        $this->actingAs($supir)->get('/dashboard')->assertRedirect(route('supir.dashboard'));

        session()->flush();
        $this->actingAs($masyarakat)->get('/dashboard')->assertRedirect(route('masyarakat.dashboard'));
    }

    public function test_legacy_dashboard_bookmarks_redirect_to_filament_panels(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        $operator = User::whereHas('role', fn ($q) => $q->where('name', 'operator'))->firstOrFail();
        $mitra = User::whereHas('role', fn ($q) => $q->where('name', 'mitra'))->firstOrFail();

        $this->actingAs($admin)->get('/admin/dashboard')->assertRedirect('/admin');

        session()->flush();
        $this->actingAs($operator)->get('/operator/dashboard')->assertRedirect('/operator');

        session()->flush();
        $this->actingAs($mitra)->get('/mitra/dashboard')->assertRedirect('/mitra');
    }

    public function test_filament_native_profile_and_breeze_profile_render_cleanly(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        $operator = User::whereHas('role', fn ($q) => $q->where('name', 'operator'))->firstOrFail();
        $mitra = User::whereHas('role', fn ($q) => $q->where('name', 'mitra'))->firstOrFail();
        $supir = User::whereHas('role', fn ($q) => $q->where('name', 'supir'))->firstOrFail();
        $masyarakat = User::whereHas('role', fn ($q) => $q->where('name', 'masyarakat'))->firstOrFail();

        foreach ([$admin, $operator, $mitra, $supir, $masyarakat] as $user) {
            if (! $user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }
        }

        $this->actingAs($admin)->get('/admin/profile')->assertStatus(200);
        $this->actingAs($admin)->get('/profile')->assertStatus(200);

        session()->flush();
        $this->actingAs($operator)->get('/operator/profile')->assertStatus(200);

        session()->flush();
        $this->actingAs($mitra)->get('/mitra/profile')->assertStatus(200);

        session()->flush();
        $this->actingAs($supir)->get('/profile')->assertStatus(200);

        session()->flush();
        $this->actingAs($masyarakat)->get('/profile')->assertStatus(200);
    }

    public function test_public_header_and_footer_render_without_broken_routes_for_all_roles(): void
    {
        $roles = ['admin', 'operator', 'mitra', 'supir', 'masyarakat'];

        // Guest
        $this->get(route('home'))->assertStatus(200);
        $this->get(route('masyarakat.info'))->assertStatus(200);

        foreach ($roles as $roleName) {
            session()->flush();
            $user = User::whereHas('role', fn ($q) => $q->where('name', $roleName))->firstOrFail();

            $this->actingAs($user)->get(route('home'))->assertStatus(200);
            $this->actingAs($user)->get(route('masyarakat.info'))->assertStatus(200);
        }
    }

    public function test_cross_role_end_to_end_emergency_order_journey_with_filament(): void
    {
        $masyarakat = User::whereHas('role', fn ($q) => $q->where('name', 'masyarakat'))->firstOrFail();
        $operator = User::whereHas('role', fn ($q) => $q->where('name', 'operator'))->firstOrFail();
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        $rs = RumahSakit::firstOrFail();
        $ambulans = Ambulans::where('status', 'Tersedia')->firstOrFail();
        $supir = Supir::where('status_online', true)->firstOrFail();

        // Bersihkan trip aktif supir dari seeder agar siap bertugas
        Pemesanan::where('supir_id', $supir->id)
            ->whereIn('status', ['diproses', 'menuju_lokasi', 'membawa_pasien'])
            ->update(['status' => 'selesai']);

        $pemesananService = app(PemesananService::class);
        $ratingService = app(RatingService::class);

        // 1. Masyarakat membuat pesanan darurat
        $order = $pemesananService->createOrder([
            'nama_pasien' => 'Pasien E2E Tahap 5',
            'kondisi_pasien' => 'Darurat kecelakaan',
            'lokasi_jemput' => 'Alun-Alun Cilacap',
            'jemput_lat' => -7.7270,
            'jemput_lng' => 109.0070,
            'rumah_sakit_id' => $rs->id,
        ], $masyarakat->id);

        // Pastikan notifikasi operator & admin mengarah ke route Filament resmi
        $opNotif = Notifikasi::where('user_id', $operator->id)->latest('id')->firstOrFail();
        $adminNotif = Notifikasi::where('user_id', $admin->id)->latest('id')->firstOrFail();
        $this->assertStringContainsString('/operator/pesanan-darurat', $opNotif->url);
        $this->assertStringContainsString('/admin/pesanan-darurat', $adminNotif->url);

        // 2. Operator melakukan dispatch lewat Filament ListPemesanans
        $this->actingAs($operator);
        Filament::setCurrentPanel(Filament::getPanel('operator'));

        Livewire::test(ListPemesanans::class)
            ->callAction(
                TestAction::make('dispatch')->table($order),
                data: [
                    'ambulans_id' => $ambulans->id,
                    'supir_id' => $supir->id,
                ]
            );

        $this->assertEquals('menunggu_konfirmasi_supir', $order->fresh()->status);
        $this->assertEquals('Ditugaskan', $ambulans->fresh()->status);

        // 3. Supir menyelesaikan misi tahap demi tahap
        $pemesananService->updateStatus($order->id, 'diproses', 'Supir menerima tugas', $supir->user_id);
        $pemesananService->updateStatus($order->id, 'menuju_lokasi', 'Menuju lokasi jemput', $supir->user_id);
        $pemesananService->updateStatus($order->id, 'membawa_pasien', 'Pasien dibawa ke RS', $supir->user_id);
        $pemesananService->updateStatus($order->id, 'selesai', 'Pasien tiba di IGD RS', $supir->user_id);

        $this->assertEquals('selesai', $order->fresh()->status);
        $this->assertEquals('Tersedia', $ambulans->fresh()->status);

        // 4. Masyarakat mengakses tracking dan memberikan rating
        session()->flush();
        $this->actingAs($masyarakat)->get(route('masyarakat.tracking', $order->id))->assertStatus(200);
        $rating = $ratingService->submitRating($order->id, $masyarakat->id, 5, 'Pelayanan darurat sangat cepat dan profesional.');
        $this->assertEquals(5, $rating->skor);

        // 5. Admin memeriksa rekap di LaporanPage Filament dan mengekspor PDF & Excel
        session()->flush();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $laporanLivewire = Livewire::test(LaporanPage::class);
        $rekap = $laporanLivewire->instance()->getRekap();
        $this->assertGreaterThanOrEqual(1, $rekap['selesai']);

        $this->actingAs($admin)->get(route('admin.laporan.export.pdf'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.laporan.export.excel'))->assertStatus(200);
    }
}

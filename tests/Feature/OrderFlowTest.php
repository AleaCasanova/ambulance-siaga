<?php

namespace Tests\Feature;

use App\Models\Ambulans;
use App\Models\Role;
use App\Models\Supir;
use App\Models\User;
use App\Models\Masyarakat;
use App\Services\PemesananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_order_flow()
    {
        // 1. Setup Roles & Users
        $roleMasyarakat = Role::where('name', 'masyarakat')->first() ?? Role::create(['name' => 'masyarakat', 'label' => 'Masyarakat']);
        $roleOperator = Role::where('name', 'operator')->first() ?? Role::create(['name' => 'operator', 'label' => 'Operator']);
        $roleSupir = Role::where('name', 'supir')->first() ?? Role::create(['name' => 'supir', 'label' => 'Supir']);

        $userMasyarakat = User::factory()->create(['role_id' => $roleMasyarakat->id]);
        Masyarakat::create(['user_id' => $userMasyarakat->id, 'nik' => '1234567890123456']);

        $userOperator = User::factory()->create(['role_id' => $roleOperator->id]);

        $userSupir = User::factory()->create(['role_id' => $roleSupir->id]);
        $supir = Supir::create([
            'user_id' => $userSupir->id,
            'nomor_sim' => '12345',
            'status_online' => true
        ]);

        $ambulans = Ambulans::create([
            'kode_ambulans' => 'AMB-001',
            'plat_nomor' => 'B 1234 CD',
            'jenis_ambulans' => 'Basic',
            'status' => 'Tersedia',
        ]);

        $service = new PemesananService();

        // 2. Masyarakat Creates Order
        $this->actingAs($userMasyarakat);
        $orderData = [
            'nama_pasien' => 'John Doe',
            'kondisi_pasien' => 'Sakit perut parah',
            'lokasi_jemput' => 'Jalan A',
            'jemput_lat' => -7.1,
            'jemput_lng' => 109.1,
        ];
        
        $order = $service->createOrder($orderData, $userMasyarakat->id);
        $this->assertEquals('menunggu', $order->status);
        $this->assertDatabaseHas('pemesanan', ['id' => $order->id, 'status' => 'menunggu']);

        // 3. Operator Assigns Order to Supir
        $this->actingAs($userOperator);
        $service->assignAmbulanceAndDriver($order->id, $ambulans->id, $supir->id, $userOperator->id);
        
        $order->refresh();
        $this->assertEquals('menunggu_konfirmasi_supir', $order->status);
        $this->assertEquals($supir->id, $order->supir_id);

        // 4. Supir Accepts Order
        $this->actingAs($userSupir);
        $service->updateStatus($order->id, 'diproses', 'Supir menerima', $userSupir->id);
        
        $order->refresh();
        $this->assertEquals('diproses', $order->status);

        // 5. Supir Completes Order
        $service->updateStatus($order->id, 'selesai', 'Selesai', $userSupir->id);
        
        $order->refresh();
        $this->assertEquals('selesai', $order->status);
        $ambulans->refresh();
        $this->assertEquals('Tersedia', $ambulans->status); // Status ambulans harus kembali tersedia
        $this->assertNotNull($order->waktu_selesai);

        // 6. Rating can be submitted even by guest / without auth session
        auth()->logout();
        $ratingService = app(\App\Services\RatingService::class);
        $rating = $ratingService->submitRating($order->id, null, 5, 'Pelayanan ambulans sangat cepat dan baik!');
        $this->assertNotNull($rating);
        $this->assertEquals(5, $rating->skor);
        $this->assertDatabaseHas('rating', [
            'pemesanan_id' => $order->id,
            'skor' => 5,
        ]);
    }

    public function test_driver_cannot_skip_pickup_stages_sequentially()
    {
        $roleOperator = Role::firstOrCreate(['name' => 'operator'], ['label' => 'Operator']);
        $roleSupir = Role::firstOrCreate(['name' => 'supir'], ['label' => 'Supir']);

        $userOperator = User::factory()->create(['role_id' => $roleOperator->id]);
        $userSupir = User::factory()->create(['role_id' => $roleSupir->id]);
        $supir = Supir::create([
            'user_id' => $userSupir->id,
            'nomor_sim' => 'SIM-999',
            'status_online' => true,
        ]);

        $ambulans = Ambulans::create([
            'kode_ambulans' => 'AMB-SEQ-01',
            'plat_nomor' => 'R 9999 AA',
            'jenis_ambulans' => 'Emergency',
            'status' => 'Tersedia',
            'lat' => -7.7050,
            'lng' => 108.9950,
        ]);

        $service = app(PemesananService::class);
        $order = $service->createOrder([
            'nama_pasien' => 'Pasien Darurat Tahapan',
            'kondisi_pasien' => 'Kritis butuh penjemputan segera',
            'lokasi_jemput' => 'Jl. Merdeka No. 10',
            'jemput_lat' => -7.7123,
            'jemput_lng' => 109.0123,
        ]);

        $service->assignAmbulanceAndDriver($order->id, $ambulans->id, $supir->id, $userOperator->id);
        $order->refresh();
        $this->assertEquals('menunggu_konfirmasi_supir', $order->status);

        // Supir login
        $this->actingAs($userSupir);

        // 1. Lompat dari 'menunggu_konfirmasi_supir' langsung ke 'selesai' harus ditolak
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'selesai')
            ->assertSee('tidak dapat dilompati');

        $order->refresh();
        $this->assertEquals('menunggu_konfirmasi_supir', $order->status);

        // 2. Terima tugas secara bertahap -> berhasil ke 'diproses'
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'diproses')
            ->assertSee('DIPROSES');

        $order->refresh();
        $this->assertEquals('diproses', $order->status);

        // 3. Dari 'diproses', mencoba melompati tahap langsung ke 'selesai' harus ditolak
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'selesai')
            ->assertSee('tidak dapat dilompati');

        $order->refresh();
        $this->assertEquals('diproses', $order->status);

        // 4. Dari 'diproses', mencoba melompati tahap langsung ke 'membawa_pasien' harus ditolak
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'membawa_pasien')
            ->assertSee('tidak dapat dilompati');

        $order->refresh();
        $this->assertEquals('diproses', $order->status);

        // 5. Tahapan berurutan berikutnya yang sah: 'menuju_lokasi'
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'menuju_lokasi')
            ->assertSee('MENUJU LOKASI');

        $order->refresh();
        $this->assertEquals('menuju_lokasi', $order->status);

        // 6. Dari 'menuju_lokasi', mencoba melompat langsung ke 'selesai' tanpa membawa pasien harus ditolak
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'selesai')
            ->assertSee('tidak dapat dilompati');

        $order->refresh();
        $this->assertEquals('menuju_lokasi', $order->status);

        // 7. Tahapan berurutan berikutnya yang sah: 'membawa_pasien'
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'membawa_pasien')
            ->assertSee('MEMBAWA PASIEN');

        $order->refresh();
        $this->assertEquals('membawa_pasien', $order->status);

        // 8. Tahapan terakhir: tiba di Rumah Sakit dan menyelesaikan tugas ('selesai')
        \Livewire\Livewire::test(\App\Livewire\Supir\OrderShow::class, ['id' => $order->id])
            ->call('updateStatus', 'selesai')
            ->assertSee('SELESAI');

        $order->refresh();
        $this->assertEquals('selesai', $order->status);
        $this->assertNotNull($order->waktu_selesai);
    }

    public function test_api_driver_cannot_skip_stages_sequentially()
    {
        $roleOperator = Role::firstOrCreate(['name' => 'operator'], ['label' => 'Operator']);
        $roleSupir = Role::firstOrCreate(['name' => 'supir'], ['label' => 'Supir']);

        $userOperator = User::factory()->create(['role_id' => $roleOperator->id]);
        $userSupir = User::factory()->create(['role_id' => $roleSupir->id]);
        $supir = Supir::create([
            'user_id' => $userSupir->id,
            'nomor_sim' => 'SIM-API-01',
            'status_online' => true,
        ]);

        $ambulans = Ambulans::create([
            'kode_ambulans' => 'AMB-API-01',
            'plat_nomor' => 'R 1111 BB',
            'jenis_ambulans' => 'Basic',
            'status' => 'Tersedia',
            'lat' => -7.7050,
            'lng' => 108.9950,
        ]);

        $service = app(PemesananService::class);
        $order = $service->createOrder([
            'nama_pasien' => 'Pasien API Tahapan',
            'kondisi_pasien' => 'Penjemputan via Mobile App',
            'lokasi_jemput' => 'Jl. Tentara Pelajar No. 5',
            'jemput_lat' => -7.7100,
            'jemput_lng' => 109.0100,
        ]);

        $service->assignAmbulanceAndDriver($order->id, $ambulans->id, $supir->id, $userOperator->id);

        $token = $userSupir->createToken('test-token')->plainTextToken;

        // 1. Dari 'menunggu_konfirmasi_supir' lompat ke 'selesai' harus 422
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/supir/trip/{$order->id}/update-status", [
                'status' => 'selesai',
            ]);
        $response->assertStatus(422);

        // 2. Terima tugas lewat API accept -> status jadi 'diproses'
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/supir/tugas/{$order->id}/accept");
        $response->assertStatus(200);

        // 3. Dari 'diproses', mencoba lompat ke 'selesai' harus 422
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/supir/trip/{$order->id}/update-status", [
                'status' => 'selesai',
            ]);
        $response->assertStatus(422);

        // 4. Dari 'diproses' lanjut ke 'menuju_lokasi' -> berhasil
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/supir/trip/{$order->id}/update-status", [
                'status' => 'menuju_lokasi',
            ]);
        $response->assertStatus(200);

        // 5. Dari 'menuju_lokasi', mencoba lompat ke 'selesai' harus 422
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/supir/trip/{$order->id}/update-status", [
                'status' => 'selesai',
            ]);
        $response->assertStatus(422);

        // 6. Dari 'menuju_lokasi' lanjut ke 'membawa_pasien' -> berhasil
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/supir/trip/{$order->id}/update-status", [
                'status' => 'membawa_pasien',
            ]);
        $response->assertStatus(200);

        // 7. Dari 'membawa_pasien' lanjut ke 'selesai' -> berhasil
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/supir/trip/{$order->id}/update-status", [
                'status' => 'selesai',
            ]);
        $response->assertStatus(200);

        $order->refresh();
        $this->assertEquals('selesai', $order->status);
    }
}

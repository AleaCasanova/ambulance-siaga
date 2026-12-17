<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilamentPanelAccessTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_unauthenticated_users_are_redirected_to_each_panel_login_and_login_pages_render(): void
    {
        $panels = ['admin', 'operator', 'mitra'];

        foreach ($panels as $panel) {
            $this->get("/{$panel}")
                ->assertRedirect("/{$panel}/login");

            $this->get("/{$panel}/login")
                ->assertStatus(200);
        }
    }

    public function test_admin_can_only_access_admin_panel(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/operator')->assertStatus(403);
        $this->actingAs($admin)->get('/mitra')->assertStatus(403);
    }

    public function test_operator_can_only_access_operator_panel(): void
    {
        $operator = User::whereHas('role', fn ($q) => $q->where('name', 'operator'))->firstOrFail();

        $this->actingAs($operator)->get('/operator')->assertStatus(200);
        $this->actingAs($operator)->get('/admin')->assertStatus(403);
        $this->actingAs($operator)->get('/mitra')->assertStatus(403);
    }

    public function test_mitra_can_only_access_mitra_panel(): void
    {
        $mitra = User::whereHas('role', fn ($q) => $q->where('name', 'mitra'))->firstOrFail();

        $this->actingAs($mitra)->get('/mitra')->assertStatus(200);
        $this->actingAs($mitra)->get('/admin')->assertStatus(403);
        $this->actingAs($mitra)->get('/operator')->assertStatus(403);
    }

    public function test_masyarakat_and_supir_cannot_access_any_filament_panel(): void
    {
        $masyarakat = User::whereHas('role', fn ($q) => $q->where('name', 'masyarakat'))->firstOrFail();
        $supir = User::whereHas('role', fn ($q) => $q->where('name', 'supir'))->firstOrFail();

        foreach ([$masyarakat, $supir] as $user) {
            $this->actingAs($user)->get('/admin')->assertStatus(403);
            $this->actingAs($user)->get('/operator')->assertStatus(403);
            $this->actingAs($user)->get('/mitra')->assertStatus(403);
        }
    }

    public function test_inactive_admin_cannot_access_admin_panel(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
        $admin->update(['is_active' => false]);

        $this->actingAs($admin->fresh())->get('/admin')->assertStatus(403);
    }
}

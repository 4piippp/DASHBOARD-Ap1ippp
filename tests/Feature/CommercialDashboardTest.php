<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommercialDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_and_shows_branding(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Ap1ippp Commerce');
        $response->assertSee('powered by');
        $response->assertSee('Ap1ippp');
    }

    public function test_authenticated_user_can_access_all_dashboard_modules(): void
    {
        $this->seed();
        $user = User::where('email', 'admin@ap1ippp.com')->firstOrFail();

        $this->actingAs($user);

        $this->get('/dashboard')->assertStatus(200)->assertSee('Command Center');
        $this->get('/sales')->assertStatus(200)->assertSee('Ledger Penjualan');
        $this->get('/sales-people')->assertStatus(200)->assertSee('Performa Sales Person');
        $this->get('/growth')->assertStatus(200)->assertSee('Analitik Omset');
        $this->get('/management')->assertStatus(200)->assertSee('Manajemen Produk');
    }
}

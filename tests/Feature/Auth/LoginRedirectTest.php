<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Tenant\Models\Tenant;
use Tests\TestCase;

class LoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_login_master_dashboarda_yonlendirilir(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'is_super_admin' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('master.dashboard'));
    }

    public function test_bir_tenantli_kullanici_login_sonrasi_tenant_dashboarda_yonlendirilir(): void
    {
        $user = User::factory()->create([
            'email' => 'user1@example.test',
            'password' => Hash::make('password'),
            'is_super_admin' => false,
        ]);

        $tenant = Tenant::create([
            'name' => 'Tenant One',
            'slug' => 'tenant-one',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);

        $user->tenants()->attach($tenant->id);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('tenant.dashboard', ['tenant' => $tenant->slug]));
    }

    public function test_cok_tenantli_kullanici_login_sonrasi_tenant_secim_ekranina_yonlendirilir(): void
    {
        $user = User::factory()->create([
            'email' => 'multi@example.test',
            'password' => Hash::make('password'),
            'is_super_admin' => false,
        ]);

        $tenantA = Tenant::create([
            'name' => 'Tenant A',
            'slug' => 'tenant-a',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);

        $tenantB = Tenant::create([
            'name' => 'Tenant B',
            'slug' => 'tenant-b',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);

        $user->tenants()->attach([$tenantA->id, $tenantB->id]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('tenant.select'));
    }

    public function test_tenant_secim_ekrani_tenant_listesini_gosterir(): void
    {
        $user = User::factory()->create([
            'email' => 'list@example.test',
            'password' => Hash::make('password'),
            'is_super_admin' => false,
        ]);

        $tenant = Tenant::create([
            'name' => 'Tenant List',
            'slug' => 'tenant-list',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);

        $user->tenants()->attach($tenant->id);

        $response = $this->actingAs($user)->get(route('tenant.select'));

        $response->assertStatus(200);
        $response->assertSee('Tenant Seç');
        $response->assertSee($tenant->name);
    }
}

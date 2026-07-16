<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_super_admin_can_access_all_tenants_data(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.com')->first();

        $tenantA = Tenant::factory()->create(['slug' => 'tenant-a']);
        $tenantB = Tenant::factory()->create(['slug' => 'tenant-b']);

        Product::factory()->create(['tenant_id' => $tenantA->id, 'name' => 'Product A']);
        Product::factory()->create(['tenant_id' => $tenantB->id, 'name' => 'Product B']);

        $response = $this->actingAs($superAdmin)->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('Product A');
        $response->assertSee('Product B');
    }

    public function test_tenant_user_cannot_access_data_from_other_tenant(): void
    {
        $tenantA = Tenant::factory()->create(['slug' => 'a']);
        $tenantB = Tenant::factory()->create(['slug' => 'b']);

        $userA = User::factory()->create([
            'tenant_id' => $tenantA->id,
            'email' => 'usera@a.test',
        ]);
        $userA->assignRole('tenant-admin');

        Product::factory()->create(['tenant_id' => $tenantA->id, 'name' => 'A Product']);
        Product::factory()->create(['tenant_id' => $tenantB->id, 'name' => 'B Product']);

        $response = $this->actingAs($userA)->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('A Product');
        $response->assertDontSee('B Product');
    }

    public function test_tenant_admin_cannot_escalate_to_super_admin(): void
    {
        $tenant = Tenant::first();
        $tenantAdmin = User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'ta@demo.test',
        ]);
        $tenantAdmin->assignRole('tenant-admin');

        $response = $this->actingAs($tenantAdmin)->get(route('users.create'));

        $response->assertOk();
        $response->assertDontSee('super-admin');
    }

    public function test_staff_user_cannot_access_admin_routes(): void
    {
        $staff = User::where('email', 'staff@demo.test')->first();

        $response = $this->actingAs($staff)->get(route('users.index'));

        $response->assertForbidden();
    }

    public function test_inactive_tenant_users_cannot_login(): void
    {
        $tenant = Tenant::factory()->create(['slug' => 'inactive', 'is_active' => false]);
        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'inactive@test.com',
        ]);
        $user->assignRole('manager');

        $response = $this->actingAs($user)->get(route('dashboard'));

        // Should be redirected to login
        $response->assertRedirect(route('login'));
    }
}

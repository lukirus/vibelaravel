<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_tenant_admin_can_view_products_list(): void
    {
        $tenantAdmin = User::where('email', 'admin@demo.test')->first();

        $response = $this->actingAs($tenantAdmin)->get(route('products.index'));

        $response->assertOk();
    }

    public function test_tenant_admin_can_create_product(): void
    {
        $tenantAdmin = User::where('email', 'admin@demo.test')->first();

        $response = $this->actingAs($tenantAdmin)->get(route('products.create'));

        $response->assertOk();
    }

    public function test_staff_can_view_products_but_cannot_delete(): void
    {
        $staff = User::where('email', 'staff@demo.test')->first();

        $response = $this->actingAs($staff)->get(route('products.index'));

        $response->assertOk();
        $this->assertTrue($staff->can('products.view'));
        $this->assertFalse($staff->can('products.delete'));
    }

    public function test_manager_can_export_products(): void
    {
        $manager = User::where('email', 'manager@demo.test')->first();

        $this->assertTrue($manager->can('products.export'));
    }

    public function test_staff_cannot_export_products(): void
    {
        $staff = User::where('email', 'staff@demo.test')->first();

        $this->assertFalse($staff->can('products.export'));
    }

    public function test_export_route_respects_permissions(): void
    {
        $manager = User::where('email', 'manager@demo.test')->first();

        $response = $this->actingAs($manager)->get(route('products.export'));

        $response->assertOk();
        $this->assertEquals(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $response->headers->get('content-type')
        );
    }
}

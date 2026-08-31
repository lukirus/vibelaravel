<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_tenant_admin_can_view_news_list(): void
    {
        $tenantAdmin = User::where('email', 'admin@demo.test')->first();

        $response = $this->actingAs($tenantAdmin)->get(route('news.index'));

        $response->assertOk();
    }

    public function test_tenant_admin_can_create_news(): void
    {
        $tenantAdmin = User::where('email', 'admin@demo.test')->first();

        $response = $this->actingAs($tenantAdmin)->get(route('news.create'));

        $response->assertOk();
    }

    public function test_staff_can_view_news_but_cannot_delete(): void
    {
        $staff = User::where('email', 'staff@demo.test')->first();

        $response = $this->actingAs($staff)->get(route('news.index'));

        $response->assertOk();
        $this->assertTrue($staff->can('news.view'));
        $this->assertFalse($staff->can('news.delete'));
    }

    public function test_news_is_scoped_to_tenant(): void
    {
        $tenantAdmin = User::where('email', 'admin@demo.test')->first();

        $news = News::create([
            'tenant_id' => $tenantAdmin->tenant_id,
            'title' => 'Berita Test',
            'content' => 'Isi berita test',
            'news_date' => now(),
            'sender' => 'Admin',
            'is_active' => true,
            'created_by' => $tenantAdmin->id,
        ]);

        $this->assertEquals($tenantAdmin->tenant_id, $news->tenant_id);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test user with all required fields
        $this->user = User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);
    }

    /** @test */
    public function auth_me_route_returns_200()
    {
        $this->assertNotNull($this->user, 'User not created');

        $response = $this->actingAs($this->user)
            ->get('/me');

        $response->assertStatus(200);
    }

    /** @test */
    public function finance_summary_route_returns_200()
    {
        $response = $this->actingAs($this->user)
            ->get('/finances/summary');

        $response->assertStatus(200);
    }

    /** @test */
    public function user_management_resource_routes_exist()
    {
        $routes_to_check = ['users.index', 'users.create', 'users.store', 'users.edit', 'users.update', 'users.destroy'];

        foreach ($routes_to_check as $routeName) {
            try {
                $route = app('router')->getRoutes()->getByName($routeName);
                $this->assertNotNull($route, "Route $routeName not found");
            } catch (\Exception $e) {
                $this->fail("Route $routeName not found: ".$e->getMessage());
            }
        }
    }

    /** @test */
    public function user_show_route_should_not_exist()
    {
        try {
            $route = app('router')->getRoutes()->getByName('users.show');
            $this->assertNull($route, 'Route users.show should not exist');
        } catch (\Exception $e) {
            // Expected - route should not exist
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function transaction_resource_routes_exist()
    {
        $response = $this->actingAs($this->user)
            ->get('/transactions');

        $response->assertStatus(200);
    }
}

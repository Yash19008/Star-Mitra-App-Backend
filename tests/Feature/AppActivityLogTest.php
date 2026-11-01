<?php

namespace Tests\Feature;

use App\Models\AppActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AppActivityLogTest extends TestCase
{
    protected string $apiKey;

    protected function setUp(): void
    {
        parent::setUp();
        $this->apiKey = config('custom_config.api_key');
    }

    /**
     * Test that unauthenticated API requests are rejected.
     */
    public function test_log_activity_requires_authentication()
    {
        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/log-activity', [
            'module_name' => 'Sales Tools',
            'module_navigation' => 'Calculators',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test logging single activity with snake_case parameters.
     */
    public function test_log_activity_single_event_snake_case()
    {
        $user = User::first() ?? User::create([
            'full_name' => 'Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Sanctum::actingAs($user);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/log-activity', [
            'module_name' => 'Sales Tools',
            'module_navigation' => 'CategoryList',
            'timestamp' => '2026-10-20T12:00:00+05:30',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'status' => 'success',
            'message' => 'App activity logged successfully.',
        ]);

        $this->assertDatabaseHas('app_activity_logs', [
            'user_id' => $user->id,
            'module_name' => 'Sales Tools',
            'module_navigation' => 'CategoryList',
        ]);
    }

    /**
     * Test logging single activity with camelCase parameters (moduleName, moduleNavigation, timeStamp).
     */
    public function test_log_activity_single_event_camel_case()
    {
        $user = User::first() ?? User::create([
            'full_name' => 'Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Sanctum::actingAs($user);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/log-activity', [
            'moduleName' => 'Other Calculators',
            'moduleNavigation' => 'SIPCalculator',
            'timeStamp' => Carbon::now()->toIso8601String(),
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('app_activity_logs', [
            'user_id' => $user->id,
            'module_name' => 'Other Calculators',
            'module_navigation' => 'SIPCalculator',
        ]);
    }

    /**
     * Test validation failure when module name is missing.
     */
    public function test_log_activity_validation_fails_without_module()
    {
        $user = User::first() ?? User::create([
            'full_name' => 'Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Sanctum::actingAs($user);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/log-activity', [
            'module_navigation' => 'SomeScreen',
        ]);

        $response->assertStatus(config('custom_config.api_error_res'));
        $response->assertJson([
            'status' => 'error',
        ]);
    }

    /**
     * Test batch logging of multiple events in single call.
     */
    public function test_log_activity_batch_events()
    {
        $user = User::first() ?? User::create([
            'full_name' => 'Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Sanctum::actingAs($user);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/log-activity', [
            'events' => [
                [
                    'moduleName' => 'Downloads',
                    'moduleNavigation' => 'Brochures',
                ],
                [
                    'moduleName' => 'Marketing',
                    'moduleNavigation' => 'Posters',
                ],
            ],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('app_activity_logs', [
            'module_name' => 'Downloads',
            'module_navigation' => 'Brochures',
        ]);
        $this->assertDatabaseHas('app_activity_logs', [
            'module_name' => 'Marketing',
            'module_navigation' => 'Posters',
        ]);
    }

    /**
     * Test Admin App Usage Dashboard view renders.
     */
    public function test_admin_dashboard_view()
    {
        $admin = User::first() ?? User::create([
            'full_name' => 'Admin User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Auth::guard('admin')->login($admin);

        $response = $this->get('/admin/app-usage');
        $response->assertStatus(200);
        $response->assertSee('App Usage Analytics');
        $response->assertSee('Activity Trend Over Time');
    }

    /**
     * Test Admin chart data endpoint.
     */
    public function test_admin_chart_data_endpoint()
    {
        $admin = User::first() ?? User::create([
            'full_name' => 'Admin User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Auth::guard('admin')->login($admin);

        $response = $this->getJson('/admin/app-usage/chart-data');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'data' => [
                'dailyActivity',
                'moduleBreakdown',
                'moduleDrilldown',
                'topNavigations',
                'totalEvents',
                'uniqueUsers',
            ],
        ]);
    }

    /**
     * Test Admin CSV export.
     */
    public function test_admin_export_csv()
    {
        $admin = User::first() ?? User::create([
            'full_name' => 'Admin User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Auth::guard('admin')->login($admin);

        $response = $this->get('/admin/app-usage/export');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    /**
     * Test Admin DataTable server-side endpoint.
     */
    public function test_admin_datatable_endpoint()
    {
        $admin = User::first() ?? User::create([
            'full_name' => 'Admin User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Auth::guard('admin')->login($admin);

        $response = $this->getJson('/admin/app-usage/datatable?draw=1&start=0&length=10');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);
    }
}

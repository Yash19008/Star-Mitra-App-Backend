<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\PlanVariant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlansMasterTest extends TestCase
{
    protected string $apiKey;
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->apiKey = config('custom_config.api_key');

        $this->adminUser = User::first() ?? User::create([
            'full_name' => 'Admin Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);
    }

    /**
     * Unauthenticated admin access should redirect.
     */
    public function test_plans_admin_requires_auth()
    {
        Auth::guard('admin')->logout();
        $response = $this->get('/admin/plans');
        $response->assertStatus(302);
    }

    /**
     * Authenticated admin can view Plans Master dashboard.
     */
    public function test_plans_admin_dashboard_renders()
    {
        Auth::guard('admin')->login($this->adminUser);

        $response = $this->get('/admin/plans');
        $response->assertStatus(200);
        $response->assertSee('Plans Master');
        $response->assertSee('Upcoming');
        $response->assertSee('Show / Hide');
        $response->assertSee('toggle-status');
        $response->assertSee('toggle-development');
        $response->assertSee('plan-status-switch');
        $response->assertSee('plan-indev-switch');
    }

    /**
     * Test creating a Plan with in_development flag.
     */
    public function test_create_plan_with_in_development()
    {
        Auth::guard('admin')->login($this->adminUser);

        $planName = 'Super Plan ' . uniqid();
        $response = $this->post('/admin/plans', [
            'name' => $planName,
            'is_active' => '1',
            'in_development' => '1',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('plans', [
            'name' => $planName,
            'is_active' => true,
            'in_development' => true,
        ]);
    }

    /**
     * Test editing a Plan.
     */
    public function test_edit_plan()
    {
        Auth::guard('admin')->login($this->adminUser);

        $plan = Plan::create([
            'name' => 'Initial Plan ' . uniqid(),
            'is_active' => true,
            'in_development' => true,
        ]);

        $updatedName = 'Updated Plan ' . uniqid();
        $response = $this->put('/admin/plans/' . $plan->id, [
            'name' => $updatedName,
            'is_active' => '0',
            'in_development' => '0',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('plans', [
            'id' => $plan->id,
            'name' => $updatedName,
            'is_active' => false,
            'in_development' => false,
        ]);
    }

    /**
     * Test AJAX toggle for Plan Status (is_active).
     */
    public function test_ajax_toggle_plan_status()
    {
        Auth::guard('admin')->login($this->adminUser);

        $plan = Plan::create([
            'name' => 'Active Toggle Plan ' . uniqid(),
            'is_active' => true,
            'in_development' => false,
        ]);

        // Toggle to inactive
        $response = $this->postJson('/admin/plans/toggle-status', [
            'id' => $plan->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['code' => 1, 'is_active' => false]);
        $this->assertFalse($plan->fresh()->is_active);

        // Toggle back to active
        $response2 = $this->postJson('/admin/plans/toggle-status', [
            'id' => $plan->id,
        ]);

        $response2->assertStatus(200);
        $response2->assertJson(['code' => 1, 'is_active' => true]);
        $this->assertTrue($plan->fresh()->is_active);
    }

    /**
     * Test AJAX toggle for Plan In Development.
     */
    public function test_ajax_toggle_plan_in_development()
    {
        Auth::guard('admin')->login($this->adminUser);

        $plan = Plan::create([
            'name' => 'Dev Toggle Plan ' . uniqid(),
            'is_active' => true,
            'in_development' => false,
        ]);

        // Toggle to in_development
        $response = $this->postJson('/admin/plans/toggle-development', [
            'id' => $plan->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['code' => 1, 'in_development' => true]);
        $this->assertTrue($plan->fresh()->in_development);

        // Toggle back to live
        $response2 = $this->postJson('/admin/plans/toggle-development', [
            'id' => $plan->id,
        ]);

        $response2->assertStatus(200);
        $response2->assertJson(['code' => 1, 'in_development' => false]);
        $this->assertFalse($plan->fresh()->in_development);
    }

    /**
     * Test API endpoint for plans with in_development and status filters.
     */
    public function test_api_plans_returns_in_development_and_filters()
    {
        Sanctum::actingAs($this->adminUser);

        $livePlan = Plan::create([
            'name' => 'Live Plan ' . uniqid(),
            'is_active' => true,
            'in_development' => false,
        ]);

        $devPlan = Plan::create([
            'name' => 'Dev Plan ' . uniqid(),
            'is_active' => true,
            'in_development' => true,
        ]);

        $inactivePlan = Plan::create([
            'name' => 'Inactive Plan ' . uniqid(),
            'is_active' => false,
            'in_development' => false,
        ]);

        // 1. Default API call (should return active plans, both live & in_dev)
        $responseDefault = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans');

        $responseDefault->assertStatus(200);
        $responseDefault->assertJsonFragment([
            'id' => $livePlan->id,
            'in_development' => false,
            'is_active' => true,
        ]);
        $responseDefault->assertJsonFragment([
            'id' => $devPlan->id,
            'in_development' => true,
            'is_active' => true,
        ]);
        $responseDefault->assertJsonMissing(['id' => $inactivePlan->id]);

        // 2. Filter only live (in_development = 0)
        $responseLive = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans?in_development=0');

        $responseLive->assertStatus(200);
        $responseLive->assertJsonFragment(['id' => $livePlan->id]);
        $responseLive->assertJsonMissing(['id' => $devPlan->id]);

        // 3. Filter only in_development = 1
        $responseDev = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans?in_development=1');

        $responseDev->assertStatus(200);
        $responseDev->assertJsonFragment(['id' => $devPlan->id]);
        $responseDev->assertJsonMissing(['id' => $livePlan->id]);

        // 4. Filter only upcoming = 1 (alias)
        $responseUpcoming = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans?upcoming=1');

        $responseUpcoming->assertStatus(200);
        $responseUpcoming->assertJsonFragment(['id' => $devPlan->id]);
        $responseUpcoming->assertJsonMissing(['id' => $livePlan->id]);

        // 5. Filter only upcoming = 0 (alias)
        $responseUpcomingLive = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans?upcoming=0');

        $responseUpcomingLive->assertStatus(200);
        $responseUpcomingLive->assertJsonFragment(['id' => $livePlan->id]);
        $responseUpcomingLive->assertJsonMissing(['id' => $devPlan->id]);
    }

    /**
     * Test API endpoint to fetch a single plan along with its active variants.
     */
    public function test_api_get_single_plan_with_variants()
    {
        Sanctum::actingAs($this->adminUser);

        $plan = Plan::create([
            'name' => 'Full Plan ' . uniqid(),
            'is_active' => true,
            'in_development' => false,
        ]);

        $variant1 = \App\Models\PlanVariant::create([
            'plan_id' => $plan->id,
            'name' => 'Variant 1 Lakh',
            'is_active' => true,
        ]);

        $variant2 = \App\Models\PlanVariant::create([
            'plan_id' => $plan->id,
            'name' => 'Variant 5 Lakh',
            'is_active' => true,
        ]);

        $inactiveVariant = \App\Models\PlanVariant::create([
            'plan_id' => $plan->id,
            'name' => 'Inactive Variant',
            'is_active' => false,
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans/' . $plan->id);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'success',
            'data' => [
                'id' => $plan->id,
                'name' => $plan->name,
                'is_active' => true,
                'in_development' => false,
                'variants' => [
                    [
                        'id' => $variant1->id,
                        'name' => 'Variant 1 Lakh',
                    ],
                    [
                        'id' => $variant2->id,
                        'name' => 'Variant 5 Lakh',
                    ],
                ]
            ]
        ]);

        // Non-existent plan returns 404
        $notFoundResponse = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans/999999');

        $notFoundResponse->assertStatus(404);

        // List plans with eager-loaded variants
        $listWithVariants = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/plans?with_variants=true');

        $listWithVariants->assertStatus(200);
        $foundPlan = collect($listWithVariants->json('data'))->firstWhere('id', $plan->id);
        $this->assertNotNull($foundPlan);
        $this->assertArrayHasKey('variants', $foundPlan);
        $this->assertCount(2, $foundPlan['variants']);
    }
}

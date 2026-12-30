<?php

namespace Tests\Feature;

use App\Helpers\Common_function;
use App\Models\ContentType;
use App\Models\OtherCalculator;
use App\Models\OtherCalculatorCategory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ContentTypeAndCalculatorsTest extends TestCase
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
    public function test_content_types_admin_requires_auth()
    {
        Auth::guard('admin')->logout();
        $response = $this->get('/admin/content-types');
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
    }

    /**
     * Authenticated admin can view Content Types dashboard.
     */
    public function test_content_types_admin_dashboard_renders()
    {
        Auth::guard('admin')->login($this->adminUser);

        $response = $this->get('/admin/content-types');
        $response->assertStatus(200);
        $response->assertSee('Content Types');
    }

    /**
     * Test creating a Content Type.
     */
    public function test_create_content_type()
    {
        Auth::guard('admin')->login($this->adminUser);

        $name = 'Video Tutorial ' . uniqid();
        $response = $this->post('/admin/content-types/insert', [
            'name' => $name,
            'is_active' => 'yes',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('content_types', [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'is_active' => 'yes',
        ]);
    }

    /**
     * Test creating a Content Type with a custom slug.
     */
    public function test_create_content_type_with_custom_slug()
    {
        Auth::guard('admin')->login($this->adminUser);

        $name = 'Interactive Tool ' . uniqid();
        $customSlug = 'custom-tool-' . uniqid();
        $response = $this->post('/admin/content-types/insert', [
            'name' => $name,
            'slug' => $customSlug,
            'is_active' => 'yes',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('content_types', [
            'name' => $name,
            'slug' => $customSlug,
            'is_active' => 'yes',
        ]);
    }

    /**
     * Test editing a Content Type and updating its slug.
     */
    public function test_edit_content_type_with_custom_slug()
    {
        Auth::guard('admin')->login($this->adminUser);

        $type = ContentType::create([
            'name' => 'Original Tool ' . uniqid(),
            'slug' => 'orig-tool-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $newSlug = 'updated-tool-' . uniqid();
        $response = $this->post('/admin/content-types/update/' . $type->id, [
            'name' => 'Original Tool Updated ' . uniqid(),
            'slug' => $newSlug,
            'is_active' => 'yes',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('content_types', [
            'id' => $type->id,
            'slug' => $newSlug,
        ]);
    }

    /**
     * Test Content Type create/edit views render the custom slug input.
     */
    public function test_content_type_views_render_slug_field()
    {
        Auth::guard('admin')->login($this->adminUser);

        $createResponse = $this->get('/admin/content-types/add');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('name="slug"', false);

        $type = ContentType::create([
            'name' => 'Slug View Test ' . uniqid(),
            'slug' => 'slug-view-test-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $editResponse = $this->get('/admin/content-types/edit/' . $type->id);
        $editResponse->assertStatus(200);
        $editResponse->assertSee('name="slug"', false);
        $editResponse->assertSee($type->slug);
    }

    /**
     * Test editing a Content Type.
     */
    public function test_edit_content_type()
    {
        Auth::guard('admin')->login($this->adminUser);

        $type = ContentType::create([
            'name' => 'Old Type ' . uniqid(),
            'slug' => 'old-type-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $updatedName = 'Updated Type ' . uniqid();
        $response = $this->post('/admin/content-types/update/' . $type->id, [
            'name' => $updatedName,
            'is_active' => 'no',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('content_types', [
            'id' => $type->id,
            'name' => $updatedName,
            'is_active' => 'no',
        ]);
    }

    /**
     * Test AJAX status toggle for Content Types.
     */
    public function test_ajax_toggle_content_type_status()
    {
        Auth::guard('admin')->login($this->adminUser);

        $type = ContentType::create([
            'name' => 'Toggle Type ' . uniqid(),
            'slug' => 'toggle-type-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $encryptedTbl = Common_function::encrypt('content_types');

        $response = $this->postJson('/admin/status', [
            'id' => $type->id,
            'tbl' => $encryptedTbl,
        ]);

        $response->assertStatus(200);
        $this->assertEquals('no', $type->fresh()->is_active);
    }

    /**
     * Test Other Calculator with PNG Icon upload.
     */
    public function test_create_other_calculator_with_png_icon()
    {
        Storage::fake('public');
        Auth::guard('admin')->login($this->adminUser);

        $category = OtherCalculatorCategory::create([
            'category_name' => 'Calc Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $iconFile = UploadedFile::fake()->image('calc_icon.png', 512, 512);

        $response = $this->post('/admin/other-calculators/insert', [
            'other_calculator_category_id' => $category->id,
            'icon' => $iconFile,
            'link' => 'https://example.com/tool',
            'remark' => 'Calculator with PNG icon',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $calc = OtherCalculator::where('other_calculator_category_id', $category->id)->first();
        $this->assertNotNull($calc);
        $this->assertNotNull($calc->icon);
        Storage::disk('public')->assertExists('uploads/other_calculators/' . $calc->icon);
    }

    /**
     * Test Other Calculator update with PNG Icon.
     */
    public function test_edit_other_calculator_with_icon()
    {
        Storage::fake('public');
        Auth::guard('admin')->login($this->adminUser);

        $category = OtherCalculatorCategory::create([
            'category_name' => 'Calc Edit Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $calc = OtherCalculator::create([
            'other_calculator_category_id' => $category->id,
            'link' => 'https://example.com/orig',
            'remarks' => 'Original calc',
            'is_active' => 'yes',
        ]);

        $newIcon = UploadedFile::fake()->image('updated_icon.png', 512, 512);

        $response = $this->post('/admin/other-calculators/update/' . $calc->id, [
            'other_calculator_category_id' => $category->id,
            'icon' => $newIcon,
            'link' => 'https://example.com/updated',
            'remark' => 'Updated calc',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $fresh = $calc->fresh();
        $this->assertEquals('https://example.com/updated', $fresh->link);
        $this->assertNotNull($fresh->icon);
        Storage::disk('public')->assertExists('uploads/other_calculators/' . $fresh->icon);
    }

    /**
     * Test API endpoint for active Content Types.
     */
    public function test_api_content_types()
    {
        Sanctum::actingAs($this->adminUser);

        $contentType = ContentType::create([
            'name' => 'API Content Type ' . uniqid(),
            'slug' => 'api-content-type-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/content-types');

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $contentType->id,
            'name' => $contentType->name,
            'is_active' => 'yes',
        ]);
    }

    /**
     * Test API endpoint categoryWiseOtherCalculator includes Icon URL.
     */
    public function test_api_other_calculator_includes_icon_url()
    {
        Sanctum::actingAs($this->adminUser);

        $category = OtherCalculatorCategory::create([
            'category_name' => 'API Test Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $calc = OtherCalculator::create([
            'other_calculator_category_id' => $category->id,
            'icon' => 'test_calc_icon.png',
            'link' => 'https://example.com/sheet',
            'is_active' => 'yes',
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators-categorywise/' . $category->id);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $calc->id,
            'other_calculator_category_id' => $category->id,
            'icon' => asset('storage/uploads/other_calculators/test_calc_icon.png'),
        ]);

        // Ensure content_type is not present
        $data = $response->json();
        $firstItem = collect($data)->firstWhere('id', $calc->id);
        $this->assertArrayNotHasKey('content_type_id', $firstItem);
        $this->assertArrayNotHasKey('content_type', $firstItem);
    }

    /**
     * Test API endpoint to fetch a single Content Type by slug.
     */
    public function test_api_get_content_type_by_slug()
    {
        Sanctum::actingAs($this->adminUser);

        $slug = 'slug-test-' . uniqid();
        $contentType = ContentType::create([
            'name' => 'Slug Test Type',
            'slug' => $slug,
            'is_active' => 'yes',
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/content-types/' . $slug);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $contentType->id,
            'name' => 'Slug Test Type',
            'slug' => $slug,
        ]);

        // Non-existent slug
        $notFoundResponse = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/content-types/non-existent-slug-xyz');

        $notFoundResponse->assertJsonFragment([
            'message' => 'Content type not found or inactive.',
        ]);
    }

    /**
     * Test Other Calculator Free/Paid flag creation, toggle, and API serialization/filtering.
     */
    public function test_other_calculator_is_paid_admin_and_api()
    {
        Auth::guard('admin')->login($this->adminUser);

        $category = OtherCalculatorCategory::create([
            'category_name' => 'Paid Test Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        // Insert Paid calculator
        $insertResp = $this->post('/admin/other-calculators/insert', [
            'other_calculator_category_id' => $category->id,
            'link' => 'https://example.com/paid-calc',
            'is_paid' => 'paid',
            'remark' => 'Paid Calculator Remark',
        ]);
        $insertResp->assertStatus(302);

        $calc = OtherCalculator::where('other_calculator_category_id', $category->id)->first();
        $this->assertNotNull($calc);
        $this->assertEquals('paid', $calc->is_paid);

        // Toggle via Ajax status-paid
        $encryptedTbl = Common_function::encrypt('other_calculators');
        $toggleResp = $this->postJson('/admin/status-paid', [
            'id' => $calc->id,
            'tbl' => $encryptedTbl,
        ]);
        $toggleResp->assertStatus(200);
        $toggleResp->assertJsonFragment(['is_paid' => 'free']);
        $this->assertEquals('free', $calc->fresh()->is_paid);

        // Also create a second paid calculator in same category
        $calcPaid = OtherCalculator::create([
            'other_calculator_category_id' => $category->id,
            'link' => 'https://example.com/premium-calc',
            'is_paid' => 'paid',
            'remarks' => 'Premium tool',
            'is_active' => 'yes',
        ]);

        // API Categorywise: verify is_paid returned
        Sanctum::actingAs($this->adminUser);
        $apiResp = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators-categorywise/' . $category->id);

        $apiResp->assertStatus(200);
        $apiResp->assertJsonFragment([
            'id' => $calc->id,
            'is_paid' => 'free',
        ]);
        $apiResp->assertJsonFragment([
            'id' => $calcPaid->id,
            'is_paid' => 'paid',
        ]);

        // API Categorywise: filter by ?is_paid=paid
        $paidOnlyResp = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators-categorywise/' . $category->id . '?is_paid=paid');

        $paidOnlyResp->assertStatus(200);
        $paidItems = $paidOnlyResp->json();
        $this->assertCount(1, $paidItems);
        $this->assertEquals($calcPaid->id, $paidItems[0]['id']);

        // API general search: filter by ?is_paid=free
        $freeOnlyResp = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators?category_id=' . $category->id . '&is_paid=free');

        $freeOnlyResp->assertStatus(200);
        $freeItems = $freeOnlyResp->json();
        $this->assertCount(1, $freeItems);
        $this->assertEquals($calc->id, $freeItems[0]['id']);
    }
}

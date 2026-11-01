<?php

namespace Tests\Feature;

use App\Helpers\Common_function;
use App\Models\ContentType;
use App\Models\OtherCalculator;
use App\Models\OtherCalculatorCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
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
     * Test creating a Content Type with auto-generated slug.
     */
    public function test_create_content_type()
    {
        Auth::guard('admin')->login($this->adminUser);

        $name = 'PDF Document ' . uniqid();
        $response = $this->post('/admin/content-types/insert', [
            'name' => $name,
            'is_active' => 'yes',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('content_types', [
            'name' => $name,
            'is_active' => 'yes',
        ]);
    }

    /**
     * Test creating a Content Type with custom slug.
     */
    public function test_create_content_type_with_custom_slug()
    {
        Auth::guard('admin')->login($this->adminUser);

        $name = 'Custom Tool ' . uniqid();
        $customSlug = 'my-custom-slug-' . uniqid();
        $response = $this->post('/admin/content-types/insert', [
            'name' => $name,
            'slug' => $customSlug,
            'is_active' => 'yes',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('content_types', [
            'name' => $name,
            'slug' => $customSlug,
            'is_active' => 'yes',
        ]);
    }

    /**
     * Test editing a Content Type and updating custom slug.
     */
    public function test_edit_content_type_with_custom_slug()
    {
        Auth::guard('admin')->login($this->adminUser);

        $type = ContentType::create([
            'name' => 'Initial Type ' . uniqid(),
            'slug' => 'initial-slug-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $updatedName = 'Updated Type ' . uniqid();
        $newCustomSlug = 'brand-new-slug-' . uniqid();
        $response = $this->post('/admin/content-types/update/' . $type->id, [
            'name' => $updatedName,
            'slug' => $newCustomSlug,
            'is_active' => 'no',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('content_types', [
            'id' => $type->id,
            'name' => $updatedName,
            'slug' => $newCustomSlug,
            'is_active' => 'no',
        ]);
    }

    /**
     * Test Content Type form renders slug field in add and edit views.
     */
    public function test_content_type_views_render_slug_field()
    {
        Auth::guard('admin')->login($this->adminUser);

        $addResponse = $this->get('/admin/content-types/add');
        $addResponse->assertStatus(200);
        $addResponse->assertSee('name="slug"', false);

        $type = ContentType::create([
            'name' => 'View Test Type ' . uniqid(),
            'slug' => 'view-test-slug-' . uniqid(),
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
     * Test Other Calculator with Content Type attached.
     */
    public function test_create_other_calculator_with_content_type()
    {
        Auth::guard('admin')->login($this->adminUser);

        $category = OtherCalculatorCategory::create([
            'category_name' => 'Calc Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $contentType = ContentType::create([
            'name' => 'Interactive Tool ' . uniqid(),
            'slug' => 'interactive-tool-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->post('/admin/other-calculators/insert', [
            'other_calculator_category_id' => $category->id,
            'content_type_id' => $contentType->id,
            'link' => 'https://example.com/tool',
            'remark' => 'Calculators with content type',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('other_calculators', [
            'other_calculator_category_id' => $category->id,
            'content_type_id' => $contentType->id,
            'link' => 'https://example.com/tool',
        ]);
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
     * Test API endpoint categoryWiseOtherCalculator includes Content Type.
     */
    public function test_api_other_calculator_includes_content_type()
    {
        Sanctum::actingAs($this->adminUser);

        $category = OtherCalculatorCategory::create([
            'category_name' => 'API Test Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $contentType = ContentType::create([
            'name' => 'Spreadsheet ' . uniqid(),
            'slug' => 'spreadsheet-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $calc = OtherCalculator::create([
            'other_calculator_category_id' => $category->id,
            'content_type_id' => $contentType->id,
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
            'content_type_id' => $contentType->id,
            'content_type_name' => $contentType->name,
        ]);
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
     * Test API endpoint to search Other Calculators by Content Type slug.
     */
    public function test_api_search_other_calculators_by_content_type_slug()
    {
        Sanctum::actingAs($this->adminUser);

        $cat1 = OtherCalculatorCategory::create([
            'category_name' => 'Slug Cat 1 ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $cat2 = OtherCalculatorCategory::create([
            'category_name' => 'Slug Cat 2 ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $slugTarget = 'pdf-tool-' . uniqid();
        $targetType = ContentType::create([
            'name' => 'PDF Tool',
            'slug' => $slugTarget,
            'is_active' => 'yes',
        ]);

        $otherType = ContentType::create([
            'name' => 'Web App',
            'slug' => 'web-app-' . uniqid(),
            'is_active' => 'yes',
        ]);

        $calcMatch1 = OtherCalculator::create([
            'other_calculator_category_id' => $cat1->id,
            'content_type_id' => $targetType->id,
            'remarks' => 'Pension PDF Formula Guide',
            'link' => 'https://example.com/pension.pdf',
            'is_active' => 'yes',
        ]);

        $calcMatch2 = OtherCalculator::create([
            'other_calculator_category_id' => $cat2->id,
            'content_type_id' => $targetType->id,
            'remarks' => 'Health Cover PDF Sheet',
            'link' => 'https://example.com/health.pdf',
            'is_active' => 'yes',
        ]);

        $calcNoMatch = OtherCalculator::create([
            'other_calculator_category_id' => $cat1->id,
            'content_type_id' => $otherType->id,
            'remarks' => 'Interactive Web App',
            'link' => 'https://example.com/calc',
            'is_active' => 'yes',
        ]);

        // Search by path param: /api/other-calculators-by-content-type/{slug}
        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators-by-content-type/' . $slugTarget);

        $response->assertStatus(200);
        $response->assertJsonFragment(['id' => $calcMatch1->id, 'remarks' => 'Pension PDF Formula Guide']);
        $response->assertJsonFragment(['id' => $calcMatch2->id, 'remarks' => 'Health Cover PDF Sheet']);
        $response->assertJsonMissing(['id' => $calcNoMatch->id]);

        // Search by query param: /api/other-calculators?content_type_slug={slug}
        $queryResponse = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators?content_type_slug=' . $slugTarget);

        $queryResponse->assertStatus(200);
        $queryResponse->assertJsonFragment(['id' => $calcMatch1->id]);
        $queryResponse->assertJsonFragment(['id' => $calcMatch2->id]);

        // Further filter by category_id
        $filteredResponse = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators-by-content-type/' . $slugTarget . '?category_id=' . $cat1->id);

        $filteredResponse->assertStatus(200);
        $filteredResponse->assertJsonFragment(['id' => $calcMatch1->id]);
        $filteredResponse->assertJsonMissing(['id' => $calcMatch2->id]);

        // Filter by keyword search
        $searchResponse = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators-by-content-type/' . $slugTarget . '?search=Pension');

        $searchResponse->assertStatus(200);
        $searchResponse->assertJsonFragment(['id' => $calcMatch1->id]);
        $searchResponse->assertJsonMissing(['id' => $calcMatch2->id]);
    }

    /**
     * Test CategoryWise Other Calculators with optional content_type_slug query filter.
     */
    public function test_api_categorywise_other_calculators_filter_by_slug()
    {
        Sanctum::actingAs($this->adminUser);

        $category = OtherCalculatorCategory::create([
            'category_name' => 'Category Filter Test ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $pdfSlug = 'pdf-slug-' . uniqid();
        $pdfType = ContentType::create([
            'name' => 'PDF Sheet',
            'slug' => $pdfSlug,
            'is_active' => 'yes',
        ]);

        $webSlug = 'web-slug-' . uniqid();
        $webType = ContentType::create([
            'name' => 'Web Tool',
            'slug' => $webSlug,
            'is_active' => 'yes',
        ]);

        $calcPdf = OtherCalculator::create([
            'other_calculator_category_id' => $category->id,
            'content_type_id' => $pdfType->id,
            'link' => 'https://example.com/pdf',
            'is_active' => 'yes',
        ]);

        $calcWeb = OtherCalculator::create([
            'other_calculator_category_id' => $category->id,
            'content_type_id' => $webType->id,
            'link' => 'https://example.com/web',
            'is_active' => 'yes',
        ]);

        // Request with content_type_slug=pdfSlug
        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/other-calculators-categorywise/' . $category->id . '?content_type_slug=' . $pdfSlug);

        $response->assertStatus(200);
        $response->assertJsonFragment(['id' => $calcPdf->id]);
        $response->assertJsonMissing(['id' => $calcWeb->id]);
    }
}


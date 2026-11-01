<?php

namespace Tests\Feature;

use App\Models\MarketingCategory;
use App\Models\MarketingPoster;
use App\Models\MarketingVideo;
use App\Models\MarketingVideoCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NestedCategoriesTest extends TestCase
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
     * Test creating a root category and a nested subcategory in Marketing.
     */
    public function test_create_nested_marketing_category()
    {
        Auth::guard('admin')->login($this->adminUser);

        // Root
        $rootName = 'Root Marketing ' . uniqid();
        $this->post('/admin/marketing-cat/insert', [
            'category_name' => $rootName,
        ]);
        $root = MarketingCategory::where('category_name', $rootName)->first();
        $this->assertNotNull($root);
        $this->assertNull($root->parent_id);

        // Child
        $childName = 'Child Marketing ' . uniqid();
        $this->post('/admin/marketing-cat/insert', [
            'category_name' => $childName,
            'parent_id' => $root->id,
        ]);
        $child = MarketingCategory::where('category_name', $childName)->first();
        $this->assertNotNull($child);
        $this->assertEquals($root->id, $child->parent_id);
        $this->assertEquals($root->category_name, $child->parent->category_name);
        $this->assertTrue($root->subcategories->contains('id', $child->id));
    }

    /**
     * Test creating a root category and a nested subcategory in Marketing Videos.
     */
    public function test_create_nested_marketing_video_category()
    {
        Auth::guard('admin')->login($this->adminUser);

        // Root
        $rootName = 'Root Video Cat ' . uniqid();
        $this->post('/admin/marketing-video-cat/insert', [
            'category_name' => $rootName,
        ]);
        $root = MarketingVideoCategory::where('category_name', $rootName)->first();
        $this->assertNotNull($root);
        $this->assertNull($root->parent_id);

        // Child
        $childName = 'Child Video Cat ' . uniqid();
        $this->post('/admin/marketing-video-cat/insert', [
            'category_name' => $childName,
            'parent_id' => $root->id,
        ]);
        $child = MarketingVideoCategory::where('category_name', $childName)->first();
        $this->assertNotNull($child);
        $this->assertEquals($root->id, $child->parent_id);
        $this->assertEquals($root->category_name, $child->parent->category_name);
        $this->assertTrue($root->subcategories->contains('id', $child->id));
    }

    /**
     * Backward-compatibility test: Marketing Category API returns root categories with nested subcategories.
     */
    public function test_api_marketing_categories_returns_nested_tree()
    {
        Sanctum::actingAs($this->adminUser);

        $root = MarketingCategory::create([
            'category_name' => 'API Root Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $child = MarketingCategory::create([
            'category_name' => 'API Child Cat ' . uniqid(),
            'parent_id' => $root->id,
            'is_active' => 'yes',
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-category-active');

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $root->id,
            'category_name' => $root->category_name,
            'parent_id' => null,
        ]);
        $response->assertJsonFragment([
            'id' => $child->id,
            'category_name' => $child->category_name,
            'parent_id' => $root->id,
        ]);
    }

    /**
     * Backward-compatibility test: Querying posters by Parent Category ID returns items from both Parent AND its Children!
     */
    public function test_api_category_wise_marketing_backward_compatibility()
    {
        Sanctum::actingAs($this->adminUser);

        $root = MarketingCategory::create([
            'category_name' => 'Parent Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $child = MarketingCategory::create([
            'category_name' => 'Child Cat ' . uniqid(),
            'parent_id' => $root->id,
            'is_active' => 'yes',
        ]);

        // Item assigned to Parent
        $parentPoster = MarketingPoster::create([
            'marketing_category_id' => $root->id,
            'remarks' => 'Parent Poster',
            'is_active' => 'yes',
        ]);

        // Item assigned to Child
        $childPoster = MarketingPoster::create([
            'marketing_category_id' => $child->id,
            'remarks' => 'Child Poster',
            'is_active' => 'yes',
        ]);

        // Querying parent ID directly (as an older app would)
        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-categorywise/' . $root->id);

        $response->assertStatus(200);
        // Both posters must be present!
        $response->assertJsonFragment(['id' => $parentPoster->id, 'remarks' => 'Parent Poster']);
        $response->assertJsonFragment(['id' => $childPoster->id, 'remarks' => 'Child Poster']);

        // Querying child ID returns only child poster
        $childResponse = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-categorywise/' . $child->id);

        $childResponse->assertStatus(200);
        $childResponse->assertJsonFragment(['id' => $childPoster->id]);
        $childResponse->assertJsonMissing(['id' => $parentPoster->id]);
    }

    /**
     * Backward-compatibility test: Querying videos by Parent Category ID returns items from both Parent AND its Children!
     */
    public function test_api_category_wise_videos_backward_compatibility()
    {
        Sanctum::actingAs($this->adminUser);

        $root = MarketingVideoCategory::create([
            'category_name' => 'Parent Video Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $child = MarketingVideoCategory::create([
            'category_name' => 'Child Video Cat ' . uniqid(),
            'parent_id' => $root->id,
            'is_active' => 'yes',
        ]);

        // Video on Parent
        $parentVideo = MarketingVideo::create([
            'marketing_video_category_id' => $root->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'remarks' => 'Parent Video',
            'is_active' => 'yes',
        ]);

        // Video on Child
        $childVideo = MarketingVideo::create([
            'marketing_video_category_id' => $child->id,
            'vimeo_link' => 'https://vimeo.com/76979871',
            'remarks' => 'Child Video',
            'is_active' => 'yes',
        ]);

        // Querying parent ID directly
        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-video-categorywise/' . $root->id);

        $response->assertStatus(200);
        $response->assertJsonFragment(['id' => $parentVideo->id, 'remarks' => 'Parent Video']);
        $response->assertJsonFragment(['id' => $childVideo->id, 'remarks' => 'Child Video']);
    }

    /**
     * Test parent category dropdown renders properly in Marketing Category Add and Edit views.
     */
    public function test_marketing_category_views_render_parent_dropdown()
    {
        Auth::guard('admin')->login($this->adminUser);

        $parentCat = MarketingCategory::create([
            'category_name' => 'Dropdown Parent Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        // Add view
        $addResponse = $this->get('/admin/marketing-cat/add');
        $addResponse->assertStatus(200);
        $addResponse->assertSee('name="parent_id"', false);
        $addResponse->assertSee($parentCat->category_name);

        // Edit view
        $childCat = MarketingCategory::create([
            'category_name' => 'Dropdown Child Cat ' . uniqid(),
            'parent_id' => $parentCat->id,
            'is_active' => 'yes',
        ]);

        $editResponse = $this->get('/admin/marketing-cat/edit/' . $childCat->id);
        $editResponse->assertStatus(200);
        $editResponse->assertSee('name="parent_id"', false);
        $editResponse->assertSee($parentCat->category_name);
        // Ensure child does not see itself in dropdown to prevent circular reference
        $editResponse->assertDontSee('<option value="' . $childCat->id . '"', false);
    }

    /**
     * Test parent category dropdown renders properly in Marketing Video Category Add and Edit views.
     */
    public function test_marketing_video_category_views_render_parent_dropdown()
    {
        Auth::guard('admin')->login($this->adminUser);

        $parentVideoCat = MarketingVideoCategory::create([
            'category_name' => 'Dropdown Video Parent ' . uniqid(),
            'is_active' => 'yes',
        ]);

        // Add view
        $addResponse = $this->get('/admin/marketing-video-cat/add');
        $addResponse->assertStatus(200);
        $addResponse->assertSee('name="parent_id"', false);
        $addResponse->assertSee($parentVideoCat->category_name);

        // Edit view
        $childVideoCat = MarketingVideoCategory::create([
            'category_name' => 'Dropdown Video Child ' . uniqid(),
            'parent_id' => $parentVideoCat->id,
            'is_active' => 'yes',
        ]);

        $editResponse = $this->get('/admin/marketing-video-cat/edit/' . $childVideoCat->id);
        $editResponse->assertStatus(200);
        $editResponse->assertSee('name="parent_id"', false);
        $editResponse->assertSee($parentVideoCat->category_name);
        // Ensure child does not see itself in dropdown
        $editResponse->assertDontSee('<option value="' . $childVideoCat->id . '"', false);
    }

    /**
     * Test improved category selection system renders in Marketing Posters Add and Edit views.
     */
    public function test_marketing_poster_category_selector_renders()
    {
        Auth::guard('admin')->login($this->adminUser);

        $parent = MarketingCategory::create([
            'category_name' => 'Poster Parent ' . uniqid(),
            'is_active' => 'yes',
        ]);
        $child = MarketingCategory::create([
            'category_name' => 'Poster Child ' . uniqid(),
            'parent_id' => $parent->id,
            'is_active' => 'yes',
        ]);

        $addResponse = $this->get('/admin/marketing-posters/add');
        $addResponse->assertStatus(200);
        $addResponse->assertSee('name="marketing_category_id"', false);
        $addResponse->assertSee('preview_badge_marketing_category_id');
        $addResponse->assertSee($parent->category_name);
        $addResponse->assertSee($child->category_name);

        $poster = MarketingPoster::create([
            'marketing_category_id' => $child->id,
            'remarks' => 'Test Poster ' . uniqid(),
            'is_paid' => 'free',
            'is_active' => 'yes',
        ]);

        $editResponse = $this->get('/admin/marketing-posters/edit/' . $poster->id);
        $editResponse->assertStatus(200);
        $editResponse->assertSee('name="marketing_category_id"', false);
        $editResponse->assertSee('preview_badge_marketing_category_id');
    }

    /**
     * Test improved category selection system renders in Marketing Videos Add and Edit views.
     */
    public function test_marketing_video_category_selector_renders()
    {
        Auth::guard('admin')->login($this->adminUser);

        $parent = MarketingVideoCategory::create([
            'category_name' => 'Video Parent ' . uniqid(),
            'is_active' => 'yes',
        ]);
        $child = MarketingVideoCategory::create([
            'category_name' => 'Video Child ' . uniqid(),
            'parent_id' => $parent->id,
            'is_active' => 'yes',
        ]);

        $addResponse = $this->get('/admin/marketing-videos/add');
        $addResponse->assertStatus(200);
        $addResponse->assertSee('name="marketing_video_category_id"', false);
        $addResponse->assertSee('preview_badge_marketing_video_category_id');
        $addResponse->assertSee($parent->category_name);
        $addResponse->assertSee($child->category_name);

        $video = MarketingVideo::create([
            'marketing_video_category_id' => $child->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'remarks' => 'Test Video ' . uniqid(),
            'is_paid' => 'free',
            'is_active' => 'yes',
        ]);

        $editResponse = $this->get('/admin/marketing-videos/edit/' . $video->id);
        $editResponse->assertStatus(200);
        $editResponse->assertSee('name="marketing_video_category_id"', false);
        $editResponse->assertSee('preview_badge_marketing_video_category_id');
    }
}


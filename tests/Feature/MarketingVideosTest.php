<?php

namespace Tests\Feature;

use App\Helpers\Common_function;
use App\Models\MarketingCategory;
use App\Models\MarketingPoster;
use App\Models\MarketingVideo;
use App\Models\MarketingVideoCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MarketingVideosTest extends TestCase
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
    public function test_marketing_videos_admin_requires_auth()
    {
        Auth::guard('admin')->logout();
        $response = $this->get('/admin/marketing-videos');
        $response->assertStatus(302);
    }

    /**
     * Authenticated admin can view the Marketing Videos dashboard.
     */
    public function test_marketing_videos_admin_dashboard_renders()
    {
        Auth::guard('admin')->login($this->adminUser);

        $response = $this->get('/admin/marketing-videos');
        $response->assertStatus(200);
        $response->assertSee('Marketing Videos');
        $response->assertSee('Free / Paid');
    }

    /**
     * Authenticated admin can view the Marketing Video Categories dashboard.
     */
    public function test_marketing_video_categories_admin_renders()
    {
        Auth::guard('admin')->login($this->adminUser);

        $response = $this->get('/admin/marketing-video-cat');
        $response->assertStatus(200);
        $response->assertSee('Marketing Video Categories');
    }

    /**
     * Test creating a Marketing Video Category.
     */
    public function test_create_marketing_video_category()
    {
        Auth::guard('admin')->login($this->adminUser);

        $categoryName = 'Test Video Cat ' . uniqid();
        $response = $this->post('/admin/marketing-video-cat/insert', [
            'category_name' => $categoryName,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('marketing_video_categories', [
            'category_name' => $categoryName,
            'is_active' => 'yes',
        ]);
    }

    /**
     * Test creating a Marketing Video with YouTube and Vimeo links and Paid status.
     */
    public function test_create_marketing_video_with_youtube_and_vimeo()
    {
        Auth::guard('admin')->login($this->adminUser);

        $category = MarketingVideoCategory::create([
            'category_name' => 'Demo Video Category',
            'is_active' => 'yes',
            'created_by' => $this->adminUser->id,
        ]);

        $response = $this->post('/admin/marketing-videos/insert', [
            'marketing_video_category_id' => $category->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'vimeo_link' => 'https://vimeo.com/76979871',
            'remarks' => 'Test Promo Video',
            'is_paid' => 'paid',
            'is_new' => 'true',
            'is_new_expiry' => 14,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('marketing_videos', [
            'marketing_video_category_id' => $category->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'vimeo_link' => 'https://vimeo.com/76979871',
            'video_type' => 'both',
            'is_paid' => 'paid',
            'remarks' => 'Test Promo Video',
        ]);
    }

    /**
     * Test AJAX toggling of is_paid on Marketing Posters.
     */
    public function test_ajax_toggle_paid_status_for_marketing_posters()
    {
        Auth::guard('admin')->login($this->adminUser);

        $category = MarketingCategory::first() ?? MarketingCategory::create([
            'category_name' => 'Posters Cat',
            'is_active' => 'yes',
        ]);

        $poster = MarketingPoster::create([
            'marketing_category_id' => $category->id,
            'remarks' => 'Poster for toggle test',
            'is_paid' => 'free',
            'is_active' => 'yes',
        ]);

        $encryptedTbl = Common_function::encrypt('marketing_posters');

        // Toggle from free -> paid
        $response1 = $this->postJson('/admin/status-paid', [
            'id' => $poster->id,
            'tbl' => $encryptedTbl,
        ]);

        $response1->assertStatus(200);
        $response1->assertJson(['code' => '1', 'is_paid' => 'paid']);
        $this->assertEquals('paid', $poster->fresh()->is_paid);

        // Toggle back from paid -> free
        $response2 = $this->postJson('/admin/status-paid', [
            'id' => $poster->id,
            'tbl' => $encryptedTbl,
        ]);

        $response2->assertStatus(200);
        $response2->assertJson(['code' => '1', 'is_paid' => 'free']);
        $this->assertEquals('free', $poster->fresh()->is_paid);
    }

    /**
     * Test AJAX toggling of is_paid on Marketing Videos.
     */
    public function test_ajax_toggle_paid_status_for_marketing_videos()
    {
        Auth::guard('admin')->login($this->adminUser);

        $category = MarketingVideoCategory::create([
            'category_name' => 'Video Toggle Cat',
            'is_active' => 'yes',
        ]);

        $video = MarketingVideo::create([
            'marketing_video_category_id' => $category->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'remarks' => 'Video for toggle test',
            'is_paid' => 'free',
            'is_active' => 'yes',
        ]);

        $encryptedTbl = Common_function::encrypt('marketing_videos');

        // Toggle from free -> paid
        $response = $this->postJson('/admin/status-paid', [
            'id' => $video->id,
            'tbl' => $encryptedTbl,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['code' => '1', 'is_paid' => 'paid']);
        $this->assertEquals('paid', $video->fresh()->is_paid);
    }

    /**
     * Test Model Accessors for parsing YouTube & Vimeo IDs.
     */
    public function test_marketing_video_model_accessors()
    {
        $video = new MarketingVideo([
            'youtube_link' => 'https://youtu.be/dQw4w9WgXcQ?t=10',
            'vimeo_link' => 'https://vimeo.com/76979871',
        ]);

        $this->assertEquals('dQw4w9WgXcQ', $video->youtube_video_id);
        $this->assertEquals('https://www.youtube.com/embed/dQw4w9WgXcQ', $video->youtube_embed_url);
        $this->assertEquals('76979871', $video->vimeo_video_id);
        $this->assertEquals('https://player.vimeo.com/video/76979871', $video->vimeo_embed_url);
    }

    /**
     * Test API endpoint for active marketing video categories.
     */
    public function test_api_marketing_video_active_categories()
    {
        Sanctum::actingAs($this->adminUser);

        $category = MarketingVideoCategory::create([
            'category_name' => 'API Video Cat Test',
            'is_active' => 'yes',
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-video-category-active');

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $category->id,
            'category_name' => 'API Video Cat Test',
            'is_active' => 'yes',
        ]);
    }

    /**
     * Test API endpoint for categorywise marketing videos with is_paid filtering.
     */
    public function test_api_marketing_video_categorywise()
    {
        Sanctum::actingAs($this->adminUser);

        $category = MarketingVideoCategory::create([
            'category_name' => 'Cat For Videos API',
            'is_active' => 'yes',
        ]);

        $freeVideo = MarketingVideo::create([
            'marketing_video_category_id' => $category->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'remarks' => 'Free Video',
            'is_paid' => 'free',
            'is_active' => 'yes',
        ]);

        $paidVideo = MarketingVideo::create([
            'marketing_video_category_id' => $category->id,
            'vimeo_link' => 'https://vimeo.com/76979871',
            'remarks' => 'Paid Video',
            'is_paid' => 'paid',
            'is_active' => 'yes',
        ]);

        // 1. Fetch all
        $responseAll = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-video-categorywise/' . $category->id);

        $responseAll->assertStatus(200);
        $responseAll->assertJsonFragment(['id' => $freeVideo->id, 'is_paid' => 'free']);
        $responseAll->assertJsonFragment(['id' => $paidVideo->id, 'is_paid' => 'paid']);

        // 2. Fetch only free
        $responseFree = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-video-categorywise/' . $category->id . '?is_paid=free');

        $responseFree->assertStatus(200);
        $responseFree->assertJsonFragment(['id' => $freeVideo->id]);
        $responseFree->assertJsonMissing(['id' => $paidVideo->id]);
    }

    /**
     * Test existing marketing-categorywise API now includes is_paid.
     */
    public function test_api_marketing_categorywise_includes_is_paid()
    {
        Sanctum::actingAs($this->adminUser);

        $category = MarketingCategory::first() ?? MarketingCategory::create([
            'category_name' => 'Category With Paid Posters',
            'is_active' => 'yes',
        ]);

        $poster = MarketingPoster::create([
            'marketing_category_id' => $category->id,
            'remarks' => 'Test Poster for is_paid',
            'is_paid' => 'paid',
            'is_active' => 'yes',
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/marketing-categorywise/' . $category->id);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $poster->id,
            'is_paid' => 'paid',
        ]);
    }
}

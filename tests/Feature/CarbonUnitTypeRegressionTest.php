<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\DownloadCategory;
use App\Models\MarketingCategory;
use App\Models\MarketingPoster;
use App\Models\MarketingVideo;
use App\Models\MarketingVideoCategory;
use App\Models\OtherCalculator;
use App\Models\OtherCalculatorCategory;
use App\Models\PushNotification;
use App\Models\SalesToolCategory;
use App\Models\SalesTools;
use App\Models\ServicingTool;
use App\Models\ServicingToolCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CarbonUnitTypeRegressionTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::first() ?? User::create([
            'full_name' => 'Admin Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);

        Auth::guard('admin')->login($this->adminUser);
        Storage::fake('public');
    }

    public function test_download_insert_and_update_accepts_string_expiry_days(): void
    {
        $category = DownloadCategory::create([
            'category_name' => 'Cat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->post('/admin/downloads/insert', [
            'download_category_id' => (string) $category->id,
            'remark' => 'Test Download',
            'is_new' => 'true',
            'is_new_expiry' => '7',
        ]);

        $response->assertStatus(302);
        $download = Download::latest('id')->first();
        $this->assertNotNull($download);
        $this->assertSame(7, (int) $download->is_new_days);
        $this->assertNotNull($download->is_new_expiry);

        $updateResponse = $this->post('/admin/downloads/update/' . $download->id, [
            'download_category_id' => (string) $category->id,
            'remark' => 'Updated Download',
            'is_new' => 'true',
            'is_new_expiry' => '14',
        ]);

        $updateResponse->assertStatus(302);
        $this->assertSame(14, (int) $download->fresh()->is_new_days);
    }

    public function test_marketing_poster_insert_and_update_accepts_string_expiry_days(): void
    {
        $category = MarketingCategory::create([
            'category_name' => 'MCat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->post('/admin/marketing-posters/insert', [
            'marketing_category_id' => (string) $category->id,
            'remarks' => 'Test Poster',
            'is_paid' => 'free',
            'is_new' => 'true',
            'is_new_expiry' => '5',
            'file' => UploadedFile::fake()->image('poster.jpg'),
        ]);

        $response->assertStatus(302);
        $poster = MarketingPoster::latest('id')->first();
        $this->assertNotNull($poster);
        $this->assertSame(5, (int) $poster->is_new_days);
        $this->assertNotNull($poster->is_new_expiry);

        $updateResponse = $this->post('/admin/marketing-posters/update/' . $poster->id, [
            'marketing_category_id' => (string) $category->id,
            'remarks' => 'Updated Poster',
            'is_paid' => 'paid',
            'is_new' => 'false',
            'is_new_expiry' => '0',
        ]);

        $updateResponse->assertStatus(302);
        $this->assertNull($poster->fresh()->is_new_expiry);
    }

    public function test_marketing_video_insert_and_update_accepts_string_expiry_days(): void
    {
        $category = MarketingVideoCategory::create([
            'category_name' => 'MVCat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->post('/admin/marketing-videos/insert', [
            'marketing_video_category_id' => (string) $category->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'remarks' => 'Test Video',
            'is_paid' => 'free',
            'is_new' => 'true',
            'is_new_expiry' => '10',
        ]);

        $response->assertStatus(302);
        $video = MarketingVideo::latest('id')->first();
        $this->assertNotNull($video);
        $this->assertSame(10, (int) $video->is_new_days);
        $this->assertNotNull($video->is_new_expiry);

        $updateResponse = $this->post('/admin/marketing-videos/update/' . $video->id, [
            'marketing_video_category_id' => (string) $category->id,
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'remarks' => 'Updated Video',
            'is_paid' => 'paid',
            'is_new' => 'true',
            'is_new_expiry' => '21',
        ]);

        $updateResponse->assertStatus(302);
        $this->assertSame(21, (int) $video->fresh()->is_new_days);
    }

    public function test_other_calculator_insert_and_update_accepts_string_expiry_days(): void
    {
        $category = OtherCalculatorCategory::create([
            'category_name' => 'OCCat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->post('/admin/other-calculators/insert', [
            'other_calculator_category_id' => (string) $category->id,
            'link' => 'https://example.com/calc',
            'is_paid' => 'free',
            'remark' => 'Test Calc',
            'is_new' => 'true',
            'is_new_expiry' => '15',
        ]);

        $response->assertStatus(302);
        $calc = OtherCalculator::latest('id')->first();
        $this->assertNotNull($calc);
        $this->assertSame(15, (int) $calc->is_new_days);
        $this->assertNotNull($calc->is_new_expiry);

        $updateResponse = $this->post('/admin/other-calculators/update/' . $calc->id, [
            'other_calculator_category_id' => (string) $category->id,
            'link' => 'https://example.com/calc-updated',
            'is_paid' => 'paid',
            'remark' => 'Updated Calc',
            'is_new' => 'true',
            'is_new_expiry' => '30',
        ]);

        $updateResponse->assertStatus(302);
        $this->assertSame(30, (int) $calc->fresh()->is_new_days);
    }

    public function test_sales_tools_insert_and_update_accepts_string_expiry_days(): void
    {
        $category = SalesToolCategory::create([
            'category_name' => 'STCat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->post('/admin/sales-tools/insert', [
            'sales_tools_category_id' => (string) $category->id,
            'link' => 'https://example.com/sales',
            'remark' => 'Test Sales Tool',
            'is_new' => 'true',
            'is_new_expiry' => '12',
        ]);

        $response->assertStatus(302);
        $sales = SalesTools::latest('id')->first();
        $this->assertNotNull($sales);
        $this->assertSame(12, (int) $sales->is_new_days);
        $this->assertNotNull($sales->is_new_expiry);

        $updateResponse = $this->post('/admin/sales-tools/update/' . $sales->id, [
            'sales_tools_category_id' => (string) $category->id,
            'link' => 'https://example.com/sales-2',
            'remark' => 'Updated Sales Tool',
            'is_new' => 'true',
            'is_new_expiry' => '20',
        ]);

        $updateResponse->assertStatus(302);
        $this->assertSame(20, (int) $sales->fresh()->is_new_days);
    }

    public function test_servicing_tools_insert_and_update_accepts_string_expiry_days(): void
    {
        $category = ServicingToolCategory::create([
            'category_name' => 'SVCat ' . uniqid(),
            'is_active' => 'yes',
        ]);

        $response = $this->post('/admin/servicing-tools/insert', [
            'servicing_tools_category_id' => (string) $category->id,
            'link' => 'https://example.com/servicing',
            'remark' => 'Test Servicing Tool',
            'message' => 'Hello',
            'is_new' => 'true',
            'is_new_expiry' => '9',
        ]);

        $response->assertStatus(302);
        $tool = ServicingTool::latest('id')->first();
        $this->assertNotNull($tool);
        $this->assertSame(9, (int) $tool->is_new_days);
        $this->assertNotNull($tool->is_new_expiry);

        $updateResponse = $this->post('/admin/servicing-tools/update/' . $tool->id, [
            'servicing_tools_category_id' => (string) $category->id,
            'link' => 'https://example.com/servicing-2',
            'remark' => 'Updated Servicing Tool',
            'message' => 'Hello 2',
            'is_new' => 'true',
            'is_new_expiry' => '18',
        ]);

        $updateResponse->assertStatus(302);
        $this->assertSame(18, (int) $tool->fresh()->is_new_days);
    }

    public function test_push_notification_monthly_recurring_accepts_string_day(): void
    {
        $response = $this->post('/admin/push-notifications', [
            'title' => 'Monthly Test',
            'body' => 'Body content',
            'is_recurring' => '1',
            'frequency' => 'monthly',
            'recurring_time' => '09:30',
            'recurring_day_monthly' => '31',
        ]);

        $response->assertStatus(302);
        $notification = PushNotification::latest('id')->first();
        $this->assertNotNull($notification);
        $this->assertSame(31, (int) $notification->recurring_day);
        $this->assertNotNull($notification->next_run_at);
    }
}

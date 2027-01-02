<?php

namespace Tests\Feature;

use App\Models\MediclaimCalculatorCategory;
use App\Models\MediclaimCalculatorProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MediclaimCalculatorTest extends TestCase
{
    use DatabaseTransactions;

    protected string $apiKey;
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        $this->apiKey = config('custom_config.api_key');

        $this->adminUser = User::first() ?? User::create([
            'full_name' => 'Admin Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);
    }

    protected function apiHeaders(): array
    {
        return [
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ];
    }

    public function test_admin_routes_require_authentication(): void
    {
        Auth::guard('admin')->logout();

        $this->get('/admin/mediclaim-calculator/categories')->assertStatus(302);
        $this->get('/admin/mediclaim-calculator/products')->assertStatus(302);
    }

    public function test_category_crud_validation_and_restrict_delete(): void
    {
        Auth::guard('admin')->login($this->adminUser);

        // Reject unsafe URL scheme
        $badUrl = $this->post('/admin/mediclaim-calculator/categories', [
            'name' => 'Unsafe Cat',
            'url' => 'javascript:alert(1)',
            'is_active' => '1',
        ]);
        $badUrl->assertSessionHasErrors('url');

        // Create category
        $catName = 'Health Plans ' . uniqid();
        $this->post('/admin/mediclaim-calculator/categories', [
            'name' => $catName,
            'url' => 'https://example.com/health-plans',
            'is_active' => '1',
            'sort_order' => '1',
        ])->assertRedirect(route('admin.mediclaim_calculator.categories.index'));

        $category = MediclaimCalculatorCategory::where('name', $catName)->firstOrFail();

        // Update category
        $updatedName = 'Updated Health ' . uniqid();
        $this->put('/admin/mediclaim-calculator/categories/' . $category->id, [
            'name' => $updatedName,
            'url' => 'https://example.com/health-updated',
            'is_active' => '1',
            'sort_order' => '2',
        ])->assertRedirect(route('admin.mediclaim_calculator.categories.index'));

        $this->assertSame($updatedName, $category->fresh()->name);

        // Toggle visibility
        $this->postJson('/admin/mediclaim-calculator/categories/toggle-status', ['id' => $category->id])
            ->assertOk()
            ->assertJson(['code' => 1, 'is_active' => false]);

        $this->assertFalse($category->fresh()->is_active);

        // Attach a product so deletion must be blocked
        $product = MediclaimCalculatorProduct::create([
            'category_id' => $category->id,
            'name' => 'Bound Product',
            'product_id' => 'BND-' . uniqid(),
            'url' => null,
            'is_upcoming' => true,
            'is_active' => true,
        ]);

        $this->delete('/admin/mediclaim-calculator/categories/' . $category->id)
            ->assertRedirect(route('admin.mediclaim_calculator.categories.index'))
            ->assertSessionHasErrors('error');

        $this->assertDatabaseHas('mediclaim_calculator_categories', ['id' => $category->id]);

        // Hard delete product, then category can be hard deleted
        $product->delete();
        $this->assertDatabaseMissing('mediclaim_calculator_products', ['id' => $product->id]);

        $this->delete('/admin/mediclaim-calculator/categories/' . $category->id)
            ->assertRedirect(route('admin.mediclaim_calculator.categories.index'));

        $this->assertDatabaseMissing('mediclaim_calculator_categories', ['id' => $category->id]);
    }

    public function test_product_crud_unique_product_id_reusable_after_hard_delete_and_toggles(): void
    {
        Auth::guard('admin')->login($this->adminUser);

        $category = MediclaimCalculatorCategory::create([
            'name' => 'Prod Cat ' . uniqid(),
            'url' => 'https://example.com/prod-cat',
            'is_active' => true,
        ]);

        $code = 'STAR-' . strtoupper(uniqid());

        // Create with optional null URL
        $this->post('/admin/mediclaim-calculator/products', [
            'category_id' => $category->id,
            'name' => 'Super Star Test',
            'product_id' => $code,
            'url' => '',
            'is_upcoming' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.mediclaim_calculator.products.index'));

        $product = MediclaimCalculatorProduct::where('product_id', $code)->firstOrFail();
        $this->assertNull($product->url);
        $this->assertTrue($product->is_upcoming);
        $this->assertTrue($product->is_active);

        // Duplicate product_id must fail validation
        $this->post('/admin/mediclaim-calculator/products', [
            'category_id' => $category->id,
            'name' => 'Duplicate Product',
            'product_id' => $code,
            'is_upcoming' => '0',
            'is_active' => '1',
        ])->assertSessionHasErrors('product_id');

        // Toggle upcoming -> false
        $this->postJson('/admin/mediclaim-calculator/products/toggle-upcoming', ['id' => $product->id])
            ->assertOk()
            ->assertJson(['code' => 1, 'is_upcoming' => false]);
        $this->assertFalse($product->fresh()->is_upcoming);

        // Toggle visibility -> false
        $this->postJson('/admin/mediclaim-calculator/products/toggle-status', ['id' => $product->id])
            ->assertOk()
            ->assertJson(['code' => 1, 'is_active' => false]);
        $this->assertFalse($product->fresh()->is_active);

        // Hard delete frees up product_id for reuse
        $this->delete('/admin/mediclaim-calculator/products/' . $product->id)
            ->assertRedirect(route('admin.mediclaim_calculator.products.index'));
        $this->assertDatabaseMissing('mediclaim_calculator_products', ['id' => $product->id]);

        $this->post('/admin/mediclaim-calculator/products', [
            'category_id' => $category->id,
            'name' => 'Recreated Product',
            'product_id' => $code,
            'url' => 'https://example.com/recreated',
            'is_upcoming' => '0',
            'is_active' => '1',
        ])->assertRedirect(route('admin.mediclaim_calculator.products.index'));

        $this->assertDatabaseHas('mediclaim_calculator_products', ['product_id' => $code]);
    }

    public function test_apis_support_category_wise_search_filters_pagination_and_cache_invalidation(): void
    {
        Sanctum::actingAs($this->adminUser);

        $cat = MediclaimCalculatorCategory::create([
            'name' => 'Retail Mediclaim ' . uniqid(),
            'url' => 'https://example.com/retail',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $hiddenCat = MediclaimCalculatorCategory::create([
            'name' => 'Hidden Mediclaim ' . uniqid(),
            'url' => 'https://example.com/hidden',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $liveCode = 'LIVE-' . uniqid();
        $upcomingCode = 'UP-' . uniqid();

        $liveProduct = MediclaimCalculatorProduct::create([
            'category_id' => $cat->id,
            'name' => 'Family Optima Alpha',
            'product_id' => $liveCode,
            'url' => 'https://example.com/alpha',
            'is_upcoming' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $upcomingProduct = MediclaimCalculatorProduct::create([
            'category_id' => $cat->id,
            'name' => 'Senior Care Beta',
            'product_id' => $upcomingCode,
            'url' => null,
            'is_upcoming' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $hiddenProduct = MediclaimCalculatorProduct::create([
            'category_id' => $cat->id,
            'name' => 'Hidden Gamma',
            'product_id' => 'HID-' . uniqid(),
            'url' => null,
            'is_upcoming' => false,
            'is_active' => false,
            'sort_order' => 3,
        ]);

        // 1. Default categories with nested products (includes active live + upcoming, excludes hidden)
        $catRes = $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/categories?with_products=true');
        $catRes->assertOk()->assertJson(['message' => 'success']);
        $catItem = collect($catRes->json('data'))->firstWhere('id', $cat->id);
        $this->assertNotNull($catItem);
        $this->assertCount(2, $catItem['products']);
        $this->assertNull(collect($catRes->json('data'))->firstWhere('id', $hiddenCat->id));

        // 2. Category-wise products + is_upcoming filter
        $catLive = $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/categories/' . $cat->id . '/products?is_upcoming=0');
        $catLive->assertOk();
        $catLive->assertJsonFragment(['product_id' => $liveCode]);
        $catLive->assertJsonMissing(['product_id' => $upcomingCode]);
        $catLive->assertJsonMissing(['id' => $hiddenProduct->id]);

        // 3. Search filter across products
        $searchRes = $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/products?search=' . urlencode('Beta'));
        $searchRes->assertOk();
        $searchRes->assertJsonFragment(['product_id' => $upcomingCode]);
        $searchRes->assertJsonMissing(['product_id' => $liveCode]);

        // 4. Optional pagination when per_page is passed
        $pagedRes = $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/categories/' . $cat->id . '/products?per_page=1');
        $pagedRes->assertOk()
            ->assertJsonStructure([
                'message',
                'data',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 2);

        // 5. Fetch single product by DB id and string product_id
        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/products/' . $liveProduct->id)
            ->assertOk()
            ->assertJsonPath('data.product_id', $liveCode)
            ->assertJsonPath('data.url', 'https://example.com/alpha');

        // Product URL is null, so it falls back to its category URL
        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/products/' . $upcomingCode)
            ->assertOk()
            ->assertJsonPath('data.id', $upcomingProduct->id)
            ->assertJsonPath('data.url', 'https://example.com/retail');

        // Nested category products also inherit category URL fallback
        $nestedUpcoming = collect($catItem['products'])->firstWhere('id', $upcomingProduct->id);
        $this->assertSame('https://example.com/retail', $nestedUpcoming['url']);

        // 6. Cache invalidation on update
        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/products/' . $liveCode)
            ->assertOk()
            ->assertJsonPath('data.name', 'Family Optima Alpha');

        $liveProduct->update(['name' => 'Family Optima Alpha v2']);

        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/products/' . $liveCode)
            ->assertOk()
            ->assertJsonPath('data.name', 'Family Optima Alpha v2');

        // 7. 404 responses for non-existent resources
        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/categories/999999')
            ->assertStatus(404);
        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/products/DOES-NOT-EXIST')
            ->assertStatus(404);
    }

    public function test_admin_datatables_endpoints_return_expected_json_structure(): void
    {
        Auth::guard('admin')->login($this->adminUser);

        $category = MediclaimCalculatorCategory::create([
            'name' => 'DT Category ' . uniqid(),
            'url' => 'https://example.com/dt-cat',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MediclaimCalculatorProduct::create([
            'category_id' => $category->id,
            'name' => 'DT Product',
            'product_id' => 'DT-' . uniqid(),
            'url' => null,
            'is_upcoming' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->getJson('/admin/mediclaim-calculator/categories/datatable?draw=1&start=0&length=10')
            ->assertOk()
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $this->getJson('/admin/mediclaim-calculator/products/datatable?draw=1&start=0&length=10&category_id=' . $category->id)
            ->assertOk()
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    public function test_drag_and_drop_reorder_categories_and_products_persists_and_invalidates_cache(): void
    {
        Auth::guard('admin')->login($this->adminUser);
        Sanctum::actingAs($this->adminUser);

        $catA = MediclaimCalculatorCategory::create([
            'name' => 'Order Cat A ' . uniqid(),
            'url' => 'https://example.com/a',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $catB = MediclaimCalculatorCategory::create([
            'name' => 'Order Cat B ' . uniqid(),
            'url' => 'https://example.com/b',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Reorder categories: B before A
        $this->postJson('/admin/mediclaim-calculator/categories/reorder', [
            'ordered_ids' => [$catB->id, $catA->id],
            'start' => 0,
        ])->assertOk()->assertJson(['code' => 1]);

        $this->assertLessThan($catA->fresh()->sort_order, $catB->fresh()->sort_order);

        $prod1 = MediclaimCalculatorProduct::create([
            'category_id' => $catA->id,
            'name' => 'Prod 1',
            'product_id' => 'ORD1-' . uniqid(),
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $prod2 = MediclaimCalculatorProduct::create([
            'category_id' => $catA->id,
            'name' => 'Prod 2',
            'product_id' => 'ORD2-' . uniqid(),
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $prodOtherCat = MediclaimCalculatorProduct::create([
            'category_id' => $catB->id,
            'name' => 'Prod Other Cat',
            'product_id' => 'ORD3-' . uniqid(),
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Prime cache for category A products
        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/categories/' . $catA->id . '/products')
            ->assertOk()
            ->assertJsonPath('data.0.id', $prod1->id);

        // Reject cross-category product ID when category_id scope is specified
        $this->postJson('/admin/mediclaim-calculator/products/reorder', [
            'ordered_ids' => [$prodOtherCat->id, $prod1->id],
            'category_id' => $catA->id,
            'start' => 0,
        ])->assertStatus(422);

        // Reorder within category A: prod2 before prod1
        $this->postJson('/admin/mediclaim-calculator/products/reorder', [
            'ordered_ids' => [$prod2->id, $prod1->id],
            'category_id' => $catA->id,
            'start' => 0,
        ])->assertOk()->assertJson(['code' => 1]);

        $this->assertSame(1, $prod2->fresh()->sort_order);
        $this->assertSame(2, $prod1->fresh()->sort_order);

        // API cache must reflect new order immediately
        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/mediclaim-calculators/categories/' . $catA->id . '/products')
            ->assertOk()
            ->assertJsonPath('data.0.id', $prod2->id)
            ->assertJsonPath('data.1.id', $prod1->id);
    }
}

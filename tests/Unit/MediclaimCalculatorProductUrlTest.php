<?php

namespace Tests\Unit;

use App\Http\Resources\MediclaimCalculatorProductResource;
use App\Models\MediclaimCalculatorCategory;
use App\Models\MediclaimCalculatorProduct;
use Illuminate\Http\Request;
use Tests\TestCase;

class MediclaimCalculatorProductUrlTest extends TestCase
{
    public function test_effective_url_prefers_product_url_then_category_url_then_null(): void
    {
        $category = new MediclaimCalculatorCategory([
            'name' => 'Health',
            'url' => 'https://example.com/category-default',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $category->id = 10;

        $withOwnUrl = new MediclaimCalculatorProduct([
            'category_id' => 10,
            'name' => 'Product A',
            'product_id' => 'PROD-A',
            'url' => 'https://example.com/product-a',
            'is_upcoming' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $withOwnUrl->id = 1;
        $withOwnUrl->setRelation('category', $category);

        $this->assertSame('https://example.com/product-a', $withOwnUrl->effective_url);
        $this->assertSame(
            'https://example.com/product-a',
            (new MediclaimCalculatorProductResource($withOwnUrl))->resolve(new Request())['url']
        );

        $fallbackToCategory = new MediclaimCalculatorProduct([
            'category_id' => 10,
            'name' => 'Product B',
            'product_id' => 'PROD-B',
            'url' => null,
            'is_upcoming' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);
        $fallbackToCategory->id = 2;
        $fallbackToCategory->setRelation('category', $category);

        $this->assertSame('https://example.com/category-default', $fallbackToCategory->effective_url);
        $this->assertSame(
            'https://example.com/category-default',
            (new MediclaimCalculatorProductResource($fallbackToCategory))->resolve(new Request())['url']
        );

        $emptyCategory = new MediclaimCalculatorCategory([
            'name' => 'Empty Cat',
            'url' => '',
            'is_active' => true,
            'sort_order' => 2,
        ]);
        $emptyCategory->id = 11;

        $bothNull = new MediclaimCalculatorProduct([
            'category_id' => 11,
            'name' => 'Product C',
            'product_id' => 'PROD-C',
            'url' => null,
            'is_upcoming' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $bothNull->id = 3;
        $bothNull->setRelation('category', $emptyCategory);

        $this->assertNull($bothNull->effective_url);
        $this->assertNull(
            (new MediclaimCalculatorProductResource($bothNull))->resolve(new Request())['url']
        );
    }
}

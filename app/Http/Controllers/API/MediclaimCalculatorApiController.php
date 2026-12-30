<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediclaimCalculatorCategoryResource;
use App\Http\Resources\MediclaimCalculatorProductResource;
use App\Models\MediclaimCalculatorCategory;
use App\Models\MediclaimCalculatorProduct;
use App\Services\MediclaimCalculatorCacheService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediclaimCalculatorApiController extends Controller
{
    private const CATEGORY_COLUMNS = ['id', 'name', 'url', 'is_active', 'sort_order', 'created_at', 'updated_at'];
    private const PRODUCT_COLUMNS = ['id', 'category_id', 'name', 'product_id', 'url', 'is_upcoming', 'is_active', 'sort_order', 'created_at', 'updated_at'];
    private const MAX_PER_PAGE = 100;

    public function __construct(
        protected MediclaimCalculatorCacheService $cache
    ) {
    }

    /**
     * List mediclaim calculator categories (optionally with nested products).
     */
    public function getCategories(Request $request): JsonResponse
    {
        $isActive = $this->parseTriStateFilter($request->input('is_active'), true);
        $withProducts = $this->parseBooleanFlag($request->input('with_products', false));
        $isUpcoming = $this->parseTriStateFilter($request->input('is_upcoming'), null);
        $search = trim((string) $request->input('search', ''));
        $perPage = $this->resolvePerPage($request);

        $buildQuery = function () use ($isActive, $withProducts, $isUpcoming, $search) {
            $query = MediclaimCalculatorCategory::query()
                ->select(self::CATEGORY_COLUMNS)
                ->withCount([
                    'products' => function (Builder $q) use ($isActive, $isUpcoming) {
                        if ($isActive !== null) {
                            $q->where('is_active', $isActive);
                        }
                        if ($isUpcoming !== null) {
                            $q->where('is_upcoming', $isUpcoming);
                        }
                    },
                ])
                ->search($search)
                ->ordered();

            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }

            if ($withProducts) {
                $query->with([
                    'products' => function ($q) use ($isActive, $isUpcoming) {
                        $q->select(self::PRODUCT_COLUMNS);
                        if ($isActive !== null) {
                            $q->where('is_active', $isActive);
                        }
                        if ($isUpcoming !== null) {
                            $q->where('is_upcoming', $isUpcoming);
                        }
                        $q->ordered();
                    },
                ]);
            }

            return $query;
        };

        if ($perPage !== null) {
            $paginator = $buildQuery()->paginate($perPage);
            if ($withProducts) {
                $this->attachCategoryToProducts($paginator->getCollection());
            }
            return $this->paginatedResponse(
                MediclaimCalculatorCategoryResource::collection($paginator->getCollection())->resolve($request),
                $paginator
            );
        }

        if ($search !== '') {
            $categories = $buildQuery()->get();
            if ($withProducts) {
                $this->attachCategoryToProducts($categories);
            }
            return response()->json([
                'message' => 'success',
                'data' => MediclaimCalculatorCategoryResource::collection($categories)->resolve($request),
            ], 200);
        }

        $cacheKey = sprintf(
            'categories:active=%s:products=%d:upcoming=%s',
            $this->triStateCacheToken($isActive),
            $withProducts ? 1 : 0,
            $this->triStateCacheToken($isUpcoming)
        );

        $data = $this->cache->remember($cacheKey, function () use ($buildQuery, $withProducts, $request) {
            $categories = $buildQuery()->get();
            if ($withProducts) {
                $this->attachCategoryToProducts($categories);
            }
            return MediclaimCalculatorCategoryResource::collection($categories)->resolve($request);
        });

        return response()->json([
            'message' => 'success',
            'data' => $data,
        ], 200);
    }

    /**
     * Fetch a single category along with its filtered products.
     */
    public function getCategory(Request $request, $id): JsonResponse
    {
        $categoryId = (int) $id;
        $isActive = $this->parseTriStateFilter($request->input('is_active'), true);
        $isUpcoming = $this->parseTriStateFilter($request->input('is_upcoming'), null);
        $search = trim((string) $request->input('search', ''));

        $fetch = function () use ($categoryId, $isActive, $isUpcoming, $search, $request) {
            $category = MediclaimCalculatorCategory::query()
                ->select(self::CATEGORY_COLUMNS)
                ->with([
                    'products' => function ($q) use ($isActive, $isUpcoming, $search) {
                        $q->select(self::PRODUCT_COLUMNS);
                        if ($isActive !== null) {
                            $q->where('is_active', $isActive);
                        }
                        if ($isUpcoming !== null) {
                            $q->where('is_upcoming', $isUpcoming);
                        }
                        if ($search !== '') {
                            $escaped = addcslashes($search, '\\%_');
                            $like = '%' . $escaped . '%';
                            $q->where(function (Builder $sub) use ($like) {
                                $sub->where('name', 'LIKE', $like)
                                    ->orWhere('product_id', 'LIKE', $like)
                                    ->orWhere('url', 'LIKE', $like);
                            });
                        }
                        $q->ordered();
                    },
                ])
                ->find($categoryId);

            if (!$category) {
                return null;
            }

            $category->products->each(function ($product) use ($category) {
                $product->setRelation('category', $category);
            });
            $category->setAttribute('products_count', $category->products->count());

            return (new MediclaimCalculatorCategoryResource($category))->resolve($request);
        };

        $data = ($search !== '')
            ? $fetch()
            : $this->cache->remember(
                sprintf(
                    'category:%d:active=%s:upcoming=%s',
                    $categoryId,
                    $this->triStateCacheToken($isActive),
                    $this->triStateCacheToken($isUpcoming)
                ),
                $fetch
            );

        if ($data === null) {
            return response()->json([
                'message' => 'Category not found',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'message' => 'success',
            'data' => $data,
        ], 200);
    }

    /**
     * Fetch products belonging to a specific category (category-wise list).
     */
    public function getCategoryProducts(Request $request, $id): JsonResponse
    {
        $categoryId = (int) $id;

        $categoryExists = $this->cache->remember(
            "category_exists:{$categoryId}",
            fn () => MediclaimCalculatorCategory::where('id', $categoryId)->exists()
        );

        if (!$categoryExists) {
            return response()->json([
                'message' => 'Category not found',
                'data' => null,
            ], 404);
        }

        return $this->listProducts($request, $categoryId);
    }

    /**
     * Fetch all products with optional search & filters.
     */
    public function getProducts(Request $request): JsonResponse
    {
        $categoryId = $request->filled('category_id') && is_numeric($request->input('category_id'))
            ? (int) $request->input('category_id')
            : null;

        return $this->listProducts($request, $categoryId);
    }

    /**
     * Fetch a single product by numeric DB id or string product_id.
     */
    public function getProduct(Request $request, string $identifier): JsonResponse
    {
        $trimmed = trim($identifier);
        $cacheKey = 'product:' . sha1($trimmed);

        $data = $this->cache->remember($cacheKey, function () use ($trimmed, $request) {
            $query = MediclaimCalculatorProduct::query()
                ->select(self::PRODUCT_COLUMNS)
                ->with('category:id,name,url,is_active');

            if (ctype_digit($trimmed)) {
                $product = (clone $query)->where('id', (int) $trimmed)->first()
                    ?? $query->where('product_id', $trimmed)->first();
            } else {
                $product = $query->where('product_id', $trimmed)->first();
            }

            if (!$product) {
                return null;
            }

            return (new MediclaimCalculatorProductResource($product))->resolve($request);
        });

        if ($data === null) {
            return response()->json([
                'message' => 'Product not found',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'message' => 'success',
            'data' => $data,
        ], 200);
    }

    private function listProducts(Request $request, ?int $categoryId): JsonResponse
    {
        $isActive = $this->parseTriStateFilter($request->input('is_active'), true);
        $isUpcoming = $this->parseTriStateFilter($request->input('is_upcoming'), null);
        $productId = trim((string) $request->input('product_id', ''));
        $search = trim((string) $request->input('search', ''));
        $perPage = $this->resolvePerPage($request);

        $buildQuery = function () use ($categoryId, $isActive, $isUpcoming, $productId, $search) {
            $query = MediclaimCalculatorProduct::query()
                ->select(self::PRODUCT_COLUMNS)
                ->with('category:id,name,url,is_active')
                ->ordered();

            if ($categoryId !== null) {
                $query->where('category_id', $categoryId);
            }

            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }

            if ($isUpcoming !== null) {
                $query->where('is_upcoming', $isUpcoming);
            }

            if ($productId !== '') {
                $query->where('product_id', $productId);
            }

            if ($search !== '') {
                $query->search($search);
            }

            return $query;
        };

        if ($perPage !== null) {
            $paginator = $buildQuery()->paginate($perPage);
            return $this->paginatedResponse(
                MediclaimCalculatorProductResource::collection($paginator->getCollection())->resolve($request),
                $paginator
            );
        }

        if ($search !== '' || $productId !== '') {
            $products = $buildQuery()->get();
            return response()->json([
                'message' => 'success',
                'data' => MediclaimCalculatorProductResource::collection($products)->resolve($request),
            ], 200);
        }

        $cacheKey = sprintf(
            'products:cat=%s:active=%s:upcoming=%s',
            $categoryId !== null ? (string) $categoryId : 'all',
            $this->triStateCacheToken($isActive),
            $this->triStateCacheToken($isUpcoming)
        );

        $data = $this->cache->remember($cacheKey, function () use ($buildQuery, $request) {
            return MediclaimCalculatorProductResource::collection($buildQuery()->get())->resolve($request);
        });

        return response()->json([
            'message' => 'success',
            'data' => $data,
        ], 200);
    }

    private function attachCategoryToProducts($categories): void
    {
        foreach ($categories as $category) {
            if ($category->relationLoaded('products')) {
                $category->products->each(function ($product) use ($category) {
                    $product->setRelation('category', $category);
                });
            }
        }
    }

    private function resolvePerPage(Request $request): ?int
    {
        if (!$request->has('per_page') || $request->input('per_page') === '' || $request->input('per_page') === null) {
            return null;
        }

        $perPage = (int) $request->input('per_page');
        return max(1, min($perPage, self::MAX_PER_PAGE));
    }

    private function parseTriStateFilter(mixed $value, ?bool $default): ?bool
    {
        if ($value === null || $value === '') {
            return $default;
        }

        if (is_string($value) && strtolower(trim($value)) === 'all') {
            return null;
        }

        $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        return $parsed ?? $default;
    }

    private function parseBooleanFlag(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    private function triStateCacheToken(?bool $value): string
    {
        if ($value === null) {
            return 'all';
        }

        return $value ? '1' : '0';
    }

    private function paginatedResponse(array $data, $paginator): JsonResponse
    {
        return response()->json([
            'message' => 'success',
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Models\MarketingCategory;
use App\Models\MarketingPoster;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class MarketingController extends Controller
{
    public function __construct()
    {
        $this->main_module = 'Marketing Category';
    }

    public function query()
    {
        return MarketingCategory::query();
    }

    protected function formatCategory($value, $includeSubcategories = true): array
    {
        $data = [
            'id' => $value->id,
            'parent_id' => $value->parent_id,
            'category_name' => $value->category_name,
            'thumbnail_image' => $value->thumbnail_image ? asset('storage/uploads/marketing/' . $value->thumbnail_image) : '',
            'icon_url' => $value->icon ? asset('storage/uploads/marketing/' . $value->icon) : '',
            'is_active' => $value->is_active,
            'is_new' => $value->is_new_status,
            'created_by' => $value->created_by,
            'created_at' => $value->created_at,
        ];

        if ($includeSubcategories) {
            $subcategories = [];
            if ($value->relationLoaded('subcategories')) {
                foreach ($value->subcategories as $sub) {
                    if ($sub->is_active == 'yes') {
                        $subcategories[] = $this->formatCategory($sub, false);
                    }
                }
            }
            $data['subcategories'] = $subcategories;
        }

        return $data;
    }

    public function activeMarketingCategory(Request $request)
    {
        $query = MarketingCategory::query()->where('is_active', 'yes');

        // Optional filter by parent_id
        if ($request->has('parent_id')) {
            $parentId = $request->parent_id;
            if ($parentId === '0' || $parentId === 'null' || empty($parentId)) {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $parentId);
            }
            $categories = $query->orderBy('id', 'DESC')->get();
            $arr = [];
            foreach ($categories as $value) {
                $arr[] = $this->formatCategory($value, false);
            }
            return $this->sendSuccessResponse($arr);
        }

        // Return flat list if requested
        if ($request->has('flat') || $request->has('all')) {
            $categories = $query->orderBy('id', 'DESC')->get();
            $arr = [];
            foreach ($categories as $value) {
                $arr[] = $this->formatCategory($value, false);
            }
            return $this->sendSuccessResponse($arr);
        }

        // Default: return root categories with nested subcategories
        $categories = $query->whereNull('parent_id')
            ->with(['subcategories' => function ($q) {
                $q->where('is_active', 'yes')->orderBy('id', 'DESC');
            }])
            ->orderBy('id', 'DESC')
            ->get();

        $arr = [];
        foreach ($categories as $value) {
            $arr[] = $this->formatCategory($value, true);
        }

        return $this->sendSuccessResponse($arr);
    }

    public function all()
    {
        $query = MarketingCategory::query()->orderBy('id', 'DESC')->get();
        $arr = [];
        foreach ($query as $value) {
            $arr[] = [
                'id' => $value->id,
                'parent_id' => $value->parent_id,
                'category_name' => $value->category_name,
                'thumbnail_image' => $value->thumbnail_image ? asset('storage/uploads/marketing/' . $value->thumbnail_image) : '',
                'icon_url' => $value->icon ? asset('storage/uploads/marketing/' . $value->icon) : '',
                'is_active' => $value->is_active,
                'is_new' => $value->is_new,
                'is_new_expiry' => $value->is_new_expiry,
                'created_by' => $value->created_by,
                'created_at' => $value->created_at,
            ];
        }
        return $this->sendSuccessResponse($arr);
    }

    public function categoryWiseMarketing(Request $request, $id)
    {
        // Backward-compatible: if $id has children, fetch items for $id AND its children
        $categoryIds = [(int)$id];
        $childIds = MarketingCategory::where('parent_id', $id)
            ->where('is_active', 'yes')
            ->pluck('id')
            ->toArray();

        if (!empty($childIds) && !$request->has('strict')) {
            $categoryIds = array_merge($categoryIds, $childIds);
        }

        $query = MarketingPoster::with('marketing_category')
            ->whereIn('marketing_category_id', $categoryIds)
            ->where('is_active', 'yes');

        if ($request->has('is_paid') && in_array($request->is_paid, ['free', 'paid'])) {
            $query->where('is_paid', $request->is_paid);
        }

        $data = $query->orderBy('id', 'DESC')->get();

        $arr = [];
        foreach ($data as $value) {
            $arr[] = [
                'id' => $value->id,
                'marketing_category_id' => $value->marketing_category_id,
                'category_name' => optional($value->marketing_category)->category_name ?: '',
                'poster' => $value->poster ? asset('storage/uploads/marketing/' . $value->poster) : '',
                'vimeo_link' => $value->vimeo_link,
                'remarks' => $value->remarks ?: null,
                'is_paid' => $value->is_paid ?? 'free',
                'is_active' => $value->is_active,
                'is_new' => Carbon::parse($value->is_new_expiry)->gt(Carbon::now()) ? true : false,
                'created_by' => $value->created_by,
                'created_at' => $value->created_at,
            ];
        }

        return $this->sendSuccessResponse($arr);
    }

    public function getTableColumn(): array
    {
        return [
            'id' => 'id',
            'parent_id' => 'parent_id',
            'category_name' => 'category_name',
            'thumbnail_image' => 'thumbnail_image',
            'is_active' => 'is_active',
            'created_by' => 'created_by',
            'created_at' => 'created_at',
        ];
    }
}

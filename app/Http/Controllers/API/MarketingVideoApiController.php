<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\MarketingVideoCategory;
use App\Models\MarketingVideo;

class MarketingVideoApiController extends Controller
{
    public function __construct()
    {
        $this->main_module = 'Marketing Video Category';
    }

    protected function formatCategory($value, $includeSubcategories = true): array
    {
        $data = [
            'id' => $value->id,
            'parent_id' => $value->parent_id,
            'category_name' => $value->category_name,
            'thumbnail_image' => $value->thumbnail_image ? asset('storage/uploads/marketing_videos/' . $value->thumbnail_image) : '',
            'icon_url' => $value->icon ? asset('storage/uploads/marketing_videos/' . $value->icon) : '',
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

    public function activeCategories(Request $request)
    {
        $query = MarketingVideoCategory::where('is_active', 'yes');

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

        // Default: return root categories with active subcategories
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
        $categories = MarketingVideoCategory::orderBy('id', 'DESC')->get();

        $arr = [];
        foreach ($categories as $value) {
            $arr[] = [
                'id' => $value->id,
                'parent_id' => $value->parent_id,
                'category_name' => $value->category_name,
                'thumbnail_image' => $value->thumbnail_image ? asset('storage/uploads/marketing_videos/' . $value->thumbnail_image) : '',
                'icon_url' => $value->icon ? asset('storage/uploads/marketing_videos/' . $value->icon) : '',
                'is_active' => $value->is_active,
                'is_new' => $value->is_new_status,
                'created_by' => $value->created_by,
                'created_at' => $value->created_at,
            ];
        }

        return $this->sendSuccessResponse($arr);
    }

    public function categoryWiseVideos(Request $request, $id)
    {
        // Backward-compatible: if $id has child categories, fetch items for $id AND all child categories
        $categoryIds = [(int)$id];
        $childIds = MarketingVideoCategory::where('parent_id', $id)
            ->where('is_active', 'yes')
            ->pluck('id')
            ->toArray();

        if (!empty($childIds) && !$request->has('strict')) {
            $categoryIds = array_merge($categoryIds, $childIds);
        }

        $query = MarketingVideo::with('marketing_video_category')
            ->whereIn('marketing_video_category_id', $categoryIds)
            ->where('is_active', 'yes');

        if ($request->has('is_paid') && in_array($request->is_paid, ['free', 'paid'])) {
            $query->where('is_paid', $request->is_paid);
        }

        $videos = $query->orderBy('id', 'DESC')->get();

        $arr = [];
        foreach ($videos as $value) {
            $arr[] = [
                'id' => $value->id,
                'marketing_video_category_id' => $value->marketing_video_category_id,
                'category_name' => optional($value->marketing_video_category)->category_name ?: '',
                'poster' => $value->poster ? asset('storage/uploads/marketing_videos/' . $value->poster) : '',
                'video_type' => $value->video_type,
                'youtube_link' => $value->youtube_link,
                'youtube_video_id' => $value->youtube_video_id,
                'youtube_embed_url' => $value->youtube_embed_url,
                'vimeo_link' => $value->vimeo_link,
                'vimeo_video_id' => $value->vimeo_video_id,
                'vimeo_embed_url' => $value->vimeo_embed_url,
                'remarks' => $value->remarks ?: null,
                'is_paid' => $value->is_paid ?? 'free',
                'is_active' => $value->is_active,
                'is_new' => $value->is_new_status,
                'created_by' => $value->created_by,
                'created_at' => $value->created_at,
            ];
        }

        return $this->sendSuccessResponse($arr);
    }
}

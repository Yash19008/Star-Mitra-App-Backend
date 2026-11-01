<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\OtherCalculatorCategory;
use App\Models\OtherCalculator;
use App\Models\ContentType;

class OtherCalculatorsController extends Controller
{
    protected string $main_module;

    public function __construct()
    {
        $this->main_module = 'Other Calculators Category';
    }

    public function query()
    {
        return OtherCalculatorCategory::query()->orderBy('id', 'DESC');
    }

    protected function formatCalculator($value): array
    {
        return [
            'id' => $value->id,
            'other_calculator_category_id' => $value->other_calculator_category_id,
            'category_name' => optional($value->other_category)->category_name ?: '',
            'content_type_id' => $value->content_type_id,
            'content_type_name' => optional($value->content_type)->name ?: null,
            'content_type' => $value->content_type ? [
                'id' => $value->content_type->id,
                'name' => $value->content_type->name,
                'slug' => $value->content_type->slug,
            ] : null,
            'remarks' => $value->remarks ?: null,
            'link' => $value->link,
            'is_active' => $value->is_active,
            'is_new' => $value->is_new_expiry ? Carbon::parse($value->is_new_expiry)->gt(Carbon::now()) : false,
            'created_by' => $value->created_by,
            'created_at' => $value->created_at,
        ];
    }

    public function activeOtherCalculatorCategory()
    {
        $categories = $this->query()
            ->where('is_active', 'yes')
            ->get()
            ->append('is_new_status');

        $arr = [];
        foreach ($categories as $value) {
            $arr[] = [
                'id' => $value->id,
                'category_name' => $value->category_name,
                'thumbnail_image' => $value->thumbnail_image ? asset('storage/uploads/other_calculators/' . $value->thumbnail_image) : '',
                'icon_url' => $value->icon ? asset('storage/uploads/other_calculators/' . $value->icon) : '',
                'is_active' => $value->is_active,
                'is_new' => $value->is_new_status,
                'created_by' => $value->created_by,
                'created_at' => $value->created_at,
            ];
        }

        return $this->sendSuccessResponse($arr);
    }

    public function all()
    {
        $categories = $this->query()->get();

        $arr = [];
        foreach ($categories as $value) {
            $arr[] = [
                'id' => $value->id,
                'category_name' => $value->category_name,
                'thumbnail_image' => $value->thumbnail_image ? asset('storage/uploads/other_calculators/' . $value->thumbnail_image) : '',
                'icon_url' => $value->icon ? asset('storage/uploads/other_calculators/' . $value->icon) : '',
                'is_active' => $value->is_active,
                'is_new' => $value->is_new,
                'is_new_expiry' => $value->is_new_expiry,
                'created_by' => $value->created_by,
                'created_at' => $value->created_at,
            ];
        }

        return $this->sendSuccessResponse($arr);
    }

    public function categoryWiseOtherCalculator(Request $request, $id)
    {
        $query = OtherCalculator::with(['other_category', 'content_type'])
            ->where('other_calculator_category_id', $id)
            ->where('is_active', 'yes');

        if ($request->filled('content_type_slug')) {
            $slug = trim($request->content_type_slug);
            $query->whereHas('content_type', function ($q) use ($slug) {
                $q->where('slug', $slug)->where('is_active', 'yes');
            });
        } elseif ($request->filled('content_type_id')) {
            $query->where('content_type_id', $request->content_type_id);
        }

        $data = $query->orderBy('id', 'DESC')->get();

        $arr = [];
        foreach ($data as $value) {
            $arr[] = $this->formatCalculator($value);
        }

        return $this->sendSuccessResponse($arr);
    }

    /**
     * Search other calculators by content type slug.
     */
    public function byContentTypeSlug(Request $request, $slug = null)
    {
        $targetSlug = $slug ?: $request->input('content_type_slug');

        $query = OtherCalculator::with(['other_category', 'content_type'])
            ->where('is_active', 'yes');

        if (!empty($targetSlug)) {
            $contentType = ContentType::where('slug', $targetSlug)
                ->where('is_active', 'yes')
                ->first();

            if (!$contentType) {
                return $this->sendErrorResponse(['message' => 'Content type not found or inactive.']);
            }

            $query->where('content_type_id', $contentType->id);
        }

        if ($request->filled('category_id')) {
            $query->where('other_calculator_category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('remarks', 'LIKE', '%' . $search . '%')
                  ->orWhere('link', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('other_category', function ($catQ) use ($search) {
                      $catQ->where('category_name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $data = $query->orderBy('id', 'DESC')->get();

        $arr = [];
        foreach ($data as $value) {
            $arr[] = $this->formatCalculator($value);
        }

        return $this->sendSuccessResponse($arr);
    }

    public function getTableColumn(): array
    {
        return [
            'id' => 'id',
            'category_name' => 'category_name',
            'thumbnail_image' => 'thumbnail_image',
            'is_active' => 'is_active',
            'created_by' => 'created_by',
            'created_at' => 'created_at',
        ];
    }
}
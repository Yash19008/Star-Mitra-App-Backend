<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContentType;

class ContentTypeApiController extends Controller
{
    public function index()
    {
        $types = ContentType::where('is_active', 'yes')
            ->orderBy('name', 'ASC')
            ->get();

        $arr = [];
        foreach ($types as $type) {
            $arr[] = [
                'id' => $type->id,
                'name' => $type->name,
                'slug' => $type->slug,
                'is_active' => $type->is_active,
                'created_at' => $type->created_at,
            ];
        }

        return $this->sendSuccessResponse($arr);
    }

    public function show($slug)
    {
        $type = ContentType::where('slug', $slug)
            ->where('is_active', 'yes')
            ->first();

        if (!$type) {
            return $this->sendErrorResponse(['message' => 'Content type not found or inactive.']);
        }

        return $this->sendSuccessResponse([
            'id' => $type->id,
            'name' => $type->name,
            'slug' => $type->slug,
            'is_active' => $type->is_active,
            'created_at' => $type->created_at,
        ]);
    }
}
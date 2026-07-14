<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function getPlans()
    {
        $plans = \App\Models\Plan::where('is_active', true)->get();
        return response()->json([
            'message' => 'success',
            'data' => $plans
        ], 200);
    }

    public function getPlanVariants($plan_id)
    {
        $variants = \App\Models\PlanVariant::where('plan_id', $plan_id)
            ->where('is_active', true)
            ->get();
            
        return response()->json([
            'message' => 'success',
            'data' => $variants
        ], 200);
    }
}

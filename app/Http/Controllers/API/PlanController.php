<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\PlanVariant;

class PlanController extends Controller
{
    public function getPlans(Request $request)
    {
        $query = Plan::query();

        // Status filter: default to active=true for backward compatibility unless 'all' or specific is requested
        if ($request->has('is_active')) {
            $isActive = $request->input('is_active');
            if ($isActive !== 'all') {
                $query->where('is_active', filter_var($isActive, FILTER_VALIDATE_BOOLEAN));
            }
        } else {
            $query->where('is_active', true);
        }

        // In development / Upcoming filter
        if ($request->has('upcoming')) {
            $upcoming = $request->input('upcoming');
            if ($upcoming !== 'all') {
                $query->where('in_development', filter_var($upcoming, FILTER_VALIDATE_BOOLEAN));
            }
        } elseif ($request->has('in_development')) {
            $inDev = $request->input('in_development');
            if ($inDev !== 'all') {
                $query->where('in_development', filter_var($inDev, FILTER_VALIDATE_BOOLEAN));
            }
        }

        // Optional eager loading of active variants
        if ($request->has('with_variants') && filter_var($request->input('with_variants'), FILTER_VALIDATE_BOOLEAN)) {
            $query->with(['variants' => function ($q) {
                $q->where('is_active', true)->orderBy('name', 'asc');
            }]);
        }

        $plans = $query->orderBy('name', 'asc')->get();

        return response()->json([
            'message' => 'success',
            'data' => $plans
        ], 200);
    }

    public function getPlan($id)
    {
        $plan = Plan::with(['variants' => function ($q) {
            $q->where('is_active', true)->orderBy('name', 'asc');
        }])->find($id);

        if (!$plan) {
            return response()->json([
                'message' => 'Plan not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => 'success',
            'data' => $plan
        ], 200);
    }

    public function getPlanVariants($plan_id)
    {
        $variants = PlanVariant::where('plan_id', $plan_id)
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();
            
        return response()->json([
            'message' => 'success',
            'data' => $variants
        ], 200);
    }
}

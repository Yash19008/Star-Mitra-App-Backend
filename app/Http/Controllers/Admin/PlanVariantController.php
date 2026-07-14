<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PlanVariant;
use App\Models\Plan;

class PlanVariantController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = PlanVariant::with('plan');

        if ($search) {
            $query->where('name', 'like', "%$search%")
                  ->orWhereHas('plan', function($q) use ($search) {
                      $q->where('name', 'like', "%$search%");
                  });
        }

        $results = $query->orderBy('id', 'desc')->paginate(10);
        
        $title = 'Plan Variants';
        $main_module = 'PlanVariants';
        return view('admin.plan_variants.index', compact('results', 'search', 'title', 'main_module'));
    }

    public function create()
    {
        $plans = Plan::where('is_active', true)->get();
        $title = 'Add Plan Variant';
        $main_module = 'PlanVariants';
        return view('admin.plan_variants.create', compact('plans', 'title', 'main_module'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        PlanVariant::create([
            'plan_id' => $request->plan_id,
            'name' => trim($request->name),
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.plan_variants.index')->with('success', 'Plan Variant created successfully.');
    }

    public function edit($id)
    {
        $variant = PlanVariant::findOrFail($id);
        $plans = Plan::where('is_active', true)->get();
        $title = 'Edit Plan Variant';
        $main_module = 'PlanVariants';
        return view('admin.plan_variants.edit', compact('variant', 'plans', 'title', 'main_module'));
    }

    public function update(Request $request, $id)
    {
        $variant = PlanVariant::findOrFail($id);

        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $variant->update([
            'plan_id' => $request->plan_id,
            'name' => trim($request->name),
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.plan_variants.index')->with('success', 'Plan Variant updated successfully.');
    }

    public function destroy($id)
    {
        $variant = PlanVariant::findOrFail($id);
        $variant->delete();

        return redirect()->route('admin.plan_variants.index')->with('success', 'Plan Variant deleted successfully.');
    }
}

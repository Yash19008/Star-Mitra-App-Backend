<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Plan;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Plan::query();

        if ($search) {
            $query->where('name', 'like', "%$search%");
        }

        $results = $query->orderBy('id', 'desc')->paginate(10);
        
        $title = 'Plans';
        $main_module = 'Plans';
        return view('admin.plans.index', compact('results', 'search', 'title', 'main_module'));
    }

    public function create()
    {
        $title = 'Add Plan';
        $main_module = 'Plans';
        return view('admin.plans.create', compact('title', 'main_module'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:plans,name',
            'is_active' => 'required|boolean',
        ]);

        Plan::create([
            'name' => trim($request->name),
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit($id)
    {
        $plan = Plan::findOrFail($id);
        $title = 'Edit Plan';
        $main_module = 'Plans';
        return view('admin.plans.edit', compact('plan', 'title', 'main_module'));
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:plans,name,'.$plan->id,
            'is_active' => 'required|boolean',
        ]);

        $plan->update([
            'name' => trim($request->name),
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        
        // We might want to check if it has variants first, but for now we just delete
        // (Or it cascades if DB foreign key is set). Wait, it's safer to delete variants first.
        $plan->variants()->delete();
        $plan->delete();

        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted successfully.');
    }
}

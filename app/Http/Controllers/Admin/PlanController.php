<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    protected string $main_module;
    protected string $currentDateTime;

    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Plans';
        $this->currentDateTime = Carbon::now()->toDateTimeString();
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Plan::query();

        if ($search) {
            $query->where('name', 'like', "%$search%");
        }

        $results = $query->orderBy('id', 'desc')->paginate(10);
        $results->appends(['search' => $search]);

        $title = 'Plans Master';
        $main_module = $this->main_module;

        return view('admin.plans.index', compact('results', 'search', 'title', 'main_module'));
    }

    public function create()
    {
        $title = 'Add Plan';
        $main_module = $this->main_module;
        return view('admin.plans.create', compact('title', 'main_module'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:plans,name',
            'is_active' => 'required|in:0,1',
            'in_development' => 'nullable|in:0,1',
        ]);

        $plan = Plan::create([
            'name' => trim($request->name),
            'is_active' => (bool)$request->is_active,
            'in_development' => (bool)$request->input('in_development', 0),
        ]);

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id ?? null,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'Plan newly added.',
            'old_data' => '',
            'new_data' => json_encode($plan->toArray()),
            'other_info' => 'Plan ID: ' . $plan->id,
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit($id)
    {
        $plan = Plan::findOrFail($id);
        $title = 'Edit Plan';
        $main_module = $this->main_module;
        return view('admin.plans.edit', compact('plan', 'title', 'main_module'));
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:plans,name,' . $plan->id,
            'is_active' => 'required|in:0,1',
            'in_development' => 'nullable|in:0,1',
        ]);

        $oldData = $plan->toArray();

        $plan->update([
            'name' => trim($request->name),
            'is_active' => (bool)$request->is_active,
            'in_development' => (bool)$request->input('in_development', 0),
        ]);

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id ?? null,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Plan updated.',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($plan->toArray()),
            'other_info' => 'Plan ID: ' . $plan->id,
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        $plan->variants()->delete();
        $plan->delete();

        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted successfully.');
    }

    public function toggleStatus(Request $request)
    {
        $id = (int)$request->input('id');
        $plan = Plan::findOrFail($id);
        $plan->is_active = !$plan->is_active;
        $plan->save();

        return response()->json([
            'code' => 1,
            'is_active' => $plan->is_active,
            'message' => 'Status changed to ' . ($plan->is_active ? 'Active' : 'Inactive') . ' successfully.',
        ]);
    }

    public function toggleDevelopment(Request $request)
    {
        $id = (int)$request->input('id');
        $plan = Plan::findOrFail($id);
        $plan->in_development = !$plan->in_development;
        $plan->save();

        return response()->json([
            'code' => 1,
            'in_development' => $plan->in_development,
            'message' => 'Plan ' . ($plan->in_development ? 'marked as In Development' : 'marked as Live') . ' successfully.',
        ]);
    }
}

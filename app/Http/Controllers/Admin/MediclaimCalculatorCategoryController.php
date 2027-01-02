<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediclaimCalculatorCategoryRequest;
use App\Models\AuditLog;
use App\Models\MediclaimCalculatorCategory;
use App\Services\MediclaimCalculatorCacheService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MediclaimCalculatorCategoryController extends Controller
{
    protected string $main_module = 'MediclaimCalculatorCategories';

    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $title = 'Mediclaim Calculator Categories';
        $main_module = $this->main_module;

        return view('admin.mediclaim_calculator.categories.index', compact('title', 'main_module'));
    }

    /**
     * Server-side DataTables JSON endpoint for Mediclaim Calculator Categories.
     */
    public function datatableData(Request $request): JsonResponse
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 25);
        if ($length < 1 || $length > 100) {
            $length = 25;
        }

        $searchValue = trim((string) $request->input('search.value', ''));
        $status = $request->input('is_active');

        $baseQuery = MediclaimCalculatorCategory::query()->withCount('products');
        $recordsTotal = MediclaimCalculatorCategory::query()->count();

        if ($status !== null && $status !== '' && in_array((string) $status, ['0', '1'], true)) {
            $baseQuery->where('is_active', (bool) (int) $status);
        }

        if ($searchValue !== '') {
            $baseQuery->search($searchValue);
        }

        $recordsFiltered = ($searchValue !== '' || ($status !== null && $status !== ''))
            ? (clone $baseQuery)->count()
            : $recordsTotal;

        $columnMap = [
            1 => 'name',
            2 => 'url',
            3 => 'products_count',
            4 => 'is_active',
        ];

        $orderColIdx = $request->input('order.0.column');
        if ($orderColIdx !== null && isset($columnMap[(int) $orderColIdx])) {
            $orderColumn = $columnMap[(int) $orderColIdx];
            $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
            $baseQuery->orderBy($orderColumn, $orderDir)->orderBy('id', 'asc');
        } else {
            $baseQuery->ordered();
        }

        $categories = $baseQuery->skip($start)->take($length)->get();
        $csrfToken = e(csrf_token());

        $data = [];
        foreach ($categories as $index => $category) {
            $id = (int) $category->id;
            $safeName = e($category->name);
            $safeUrl = e($category->url);
            $displayUrl = e(Str::limit($category->url, 70));
            $productsUrl = e(route('admin.mediclaim_calculator.products.index', ['category_id' => $id]));
            $editUrl = e(route('admin.mediclaim_calculator.categories.edit', $id));
            $deleteUrl = e(route('admin.mediclaim_calculator.categories.destroy', $id));
            $checked = $category->is_active ? 'checked' : '';
            $badgeClass = $category->is_active ? 'badge-success' : 'badge-danger';
            $badgeText = $category->is_active ? 'Visible' : 'Hidden';

            $urlHtml = '<a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer">'
                . $displayUrl . ' <i class="ft-external-link ml-1 font-small-2"></i></a>';

            $productsHtml = '<a href="' . $productsUrl . '" class="badge badge-info" style="font-size:12px;">'
                . (int) $category->products_count . '</a>';

            $statusHtml = '<div class="custom-control custom-switch custom-control-inline mb-1 mb-xl-0" '
                . 'style="display:inline-flex; justify-content:center; align-items:center;">'
                . '<input type="checkbox" class="custom-control-input mcc-status-switch" '
                . 'id="mcc-status-switch-' . $id . '" data-id="' . $id . '" ' . $checked . ' style="cursor:pointer;">'
                . '<label class="custom-control-label mr-1" for="mcc-status-switch-' . $id . '" style="cursor:pointer;">'
                . '<span class="badge ' . $badgeClass . '" id="mcc-status-badge-' . $id . '" style="font-size: 11px;">'
                . $badgeText . '</span></label></div>';

            $actionHtml = '<a href="' . $editUrl . '" data-toggle="tooltip" title="Edit">'
                . '<i class="ft-edit-2 font-medium-3 mr-2"></i></a>'
                . '<form action="' . $deleteUrl . '" method="POST" class="d-inline">'
                . '<input type="hidden" name="_token" value="' . $csrfToken . '">'
                . '<input type="hidden" name="_method" value="DELETE">'
                . '<button type="submit" style="background:none;border:none;color:#ff4961;cursor:pointer;" '
                . 'onclick="return confirm(\'Permanently delete this category? This cannot be undone.\')" '
                . 'data-toggle="tooltip" title="Delete"><i class="ft-trash-2 font-medium-3"></i></button>'
                . '</form>';

            $srHtml = '<span class="d-inline-flex align-items-center justify-content-center">'
                . '<i class="ft-menu drag-handle mr-1" title="Drag to reorder"></i>'
                . '<span class="sr-no-text">' . ($start + $index + 1) . '</span>'
                . '</span>';

            $data[] = [
                'DT_RowAttr' => ['data-id' => $id],
                'sr_no' => $srHtml,
                'name' => '<span class="font-weight-bold">' . $safeName . '</span>',
                'url' => '<div style="word-break:break-all;">' . $urlHtml . '</div>',
                'products_count' => $productsHtml,
                'is_active' => $statusHtml,
                'action' => $actionHtml,
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function create()
    {
        $title = 'Add Mediclaim Calculator Category';
        $main_module = $this->main_module;
        $nextOrder = max(1, ((int) MediclaimCalculatorCategory::max('sort_order')) + 1);

        return view('admin.mediclaim_calculator.categories.create', compact('title', 'main_module', 'nextOrder'));
    }

    public function store(MediclaimCalculatorCategoryRequest $request)
    {
        $validated = $request->validated();
        $adminId = Auth::guard('admin')->id();

        $category = MediclaimCalculatorCategory::create([
            'name' => $validated['name'],
            'url' => $validated['url'],
            'is_active' => (bool) (int) $validated['is_active'],
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'created_by' => $adminId,
            'updated_by' => $adminId,
        ]);

        $this->writeAuditLog($request, 'Add', 'Mediclaim calculator category created.', [], $category->toArray(), 'Category ID: ' . $category->id);

        return redirect()
            ->route('admin.mediclaim_calculator.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = MediclaimCalculatorCategory::findOrFail($id);
        $title = 'Edit Mediclaim Calculator Category';
        $main_module = $this->main_module;

        return view('admin.mediclaim_calculator.categories.edit', compact('category', 'title', 'main_module'));
    }

    public function update(MediclaimCalculatorCategoryRequest $request, $id)
    {
        $category = MediclaimCalculatorCategory::findOrFail($id);
        $validated = $request->validated();
        $oldData = $category->toArray();

        $category->update([
            'name' => $validated['name'],
            'url' => $validated['url'],
            'is_active' => (bool) (int) $validated['is_active'],
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'updated_by' => Auth::guard('admin')->id(),
        ]);

        $this->writeAuditLog($request, 'Update', 'Mediclaim calculator category updated.', $oldData, $category->fresh()->toArray(), 'Category ID: ' . $category->id);

        return redirect()
            ->route('admin.mediclaim_calculator.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $category = MediclaimCalculatorCategory::findOrFail($id);

        if ($category->products()->exists()) {
            return redirect()
                ->route('admin.mediclaim_calculator.categories.index')
                ->withErrors(['error' => 'Cannot delete this category because it still has products assigned. Please delete or reassign its products first.']);
        }

        $oldData = $category->toArray();

        try {
            $category->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.mediclaim_calculator.categories.index')
                ->withErrors(['error' => 'Cannot delete this category because it is referenced by existing products.']);
        }

        $this->writeAuditLog($request, 'Delete', 'Mediclaim calculator category deleted.', $oldData, [], 'Category ID: ' . $id);

        return redirect()
            ->route('admin.mediclaim_calculator.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $id = (int) $request->input('id');
        $category = MediclaimCalculatorCategory::find($id);

        if (!$category) {
            return response()->json([
                'code' => 0,
                'message' => 'Category not found.',
            ], 404);
        }

        $oldData = $category->toArray();
        $category->is_active = !$category->is_active;
        $category->updated_by = Auth::guard('admin')->id();
        $category->save();

        $this->writeAuditLog(
            $request,
            'Update',
            'Mediclaim calculator category visibility toggled.',
            $oldData,
            $category->toArray(),
            'Category ID: ' . $category->id
        );

        return response()->json([
            'code' => 1,
            'is_active' => $category->is_active,
            'message' => 'Category is now ' . ($category->is_active ? 'Visible' : 'Hidden') . '.',
        ]);
    }

    /**
     * Persist drag-and-drop sort order for categories using a single atomic bulk UPDATE.
     */
    public function reorder(Request $request, MediclaimCalculatorCacheService $cache): JsonResponse
    {
        $validated = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1', 'max:200'],
            'ordered_ids.*' => ['required', 'integer', 'distinct', 'exists:mediclaim_calculator_categories,id'],
            'start' => ['nullable', 'integer', 'min:0'],
        ]);

        $orderedIds = array_map('intval', $validated['ordered_ids']);
        $start = max(0, (int) ($validated['start'] ?? 0));

        $allIds = MediclaimCalculatorCategory::query()
            ->ordered()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $total = count($allIds);
        if ($total === 0) {
            return response()->json(['code' => 1, 'message' => 'Nothing to reorder.']);
        }

        // Replace only the slice matching submitted IDs while keeping other pages untouched in sequence.
        $submittedSet = array_flip($orderedIds);
        $remaining = array_values(array_filter($allIds, fn ($id) => !isset($submittedSet[$id])));
        $insertAt = min($start, count($remaining));
        array_splice($remaining, $insertAt, 0, $orderedIds);

        $now = Carbon::now()->toDateTimeString();
        $adminId = Auth::guard('admin')->id();

        DB::transaction(function () use ($remaining, $now, $adminId) {
            $cases = [];
            $bindings = [];
            $idPlaceholders = [];

            foreach ($remaining as $position => $id) {
                $cases[] = 'WHEN ? THEN ?';
                $bindings[] = $id;
                $bindings[] = $position + 1;
                $idPlaceholders[] = '?';
            }

            $bindings[] = $adminId;
            $bindings[] = $now;
            $idBindings = $remaining;

            $sql = 'UPDATE mediclaim_calculator_categories '
                . 'SET sort_order = CASE id ' . implode(' ', $cases) . ' END, '
                . 'updated_by = ?, updated_at = ? '
                . 'WHERE id IN (' . implode(',', $idPlaceholders) . ')';

            DB::update($sql, array_merge($bindings, $idBindings));
        });

        $cache->flush();

        $this->writeAuditLog(
            $request,
            'Reorder',
            'Mediclaim calculator categories reordered.',
            [],
            ['ordered_ids' => $orderedIds, 'start' => $start]
        );

        return response()->json([
            'code' => 1,
            'message' => 'Category order updated successfully.',
        ]);
    }

    private function writeAuditLog(Request $request, string $action, string $message, array $oldData, array $newData, string $otherInfo = ''): void
    {
        AuditLog::create([
            'user_id' => Auth::guard('admin')->id(),
            'timestamp' => Carbon::now()->toDateTimeString(),
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => $action,
            'module' => $this->main_module,
            'message' => $message,
            'old_data' => !empty($oldData) ? json_encode($oldData) : '',
            'new_data' => !empty($newData) ? json_encode($newData) : '',
            'other_info' => $otherInfo,
        ]);
    }
}

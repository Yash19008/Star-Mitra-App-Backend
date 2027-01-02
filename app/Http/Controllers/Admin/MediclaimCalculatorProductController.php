<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediclaimCalculatorProductRequest;
use App\Models\AuditLog;
use App\Models\MediclaimCalculatorCategory;
use App\Models\MediclaimCalculatorProduct;
use App\Services\MediclaimCalculatorCacheService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MediclaimCalculatorProductController extends Controller
{
    protected string $main_module = 'MediclaimCalculatorProducts';

    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $categoryId = $request->input('category_id');

        $categories = MediclaimCalculatorCategory::query()
            ->select(['id', 'name', 'is_active'])
            ->ordered()
            ->get();

        $title = 'Mediclaim Calculator Products';
        $main_module = $this->main_module;

        return view('admin.mediclaim_calculator.products.index', compact(
            'categories',
            'categoryId',
            'title',
            'main_module'
        ));
    }

    /**
     * Server-side DataTables JSON endpoint for Mediclaim Calculator Products.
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
        $categoryId = $request->input('category_id');
        $isUpcoming = $request->input('is_upcoming');
        $status = $request->input('is_active');

        $hasCategoryFilter = $categoryId !== null && $categoryId !== '' && is_numeric($categoryId);
        $hasUpcomingFilter = $isUpcoming !== null && $isUpcoming !== '' && in_array((string) $isUpcoming, ['0', '1'], true);
        $hasStatusFilter = $status !== null && $status !== '' && in_array((string) $status, ['0', '1'], true);

        $recordsTotal = MediclaimCalculatorProduct::query()->count();

        $baseQuery = MediclaimCalculatorProduct::query()
            ->with('category:id,name,url,is_active');

        if ($hasCategoryFilter) {
            $baseQuery->where('mediclaim_calculator_products.category_id', (int) $categoryId);
        }

        if ($hasUpcomingFilter) {
            $baseQuery->where('mediclaim_calculator_products.is_upcoming', (bool) (int) $isUpcoming);
        }

        if ($hasStatusFilter) {
            $baseQuery->where('mediclaim_calculator_products.is_active', (bool) (int) $status);
        }

        if ($searchValue !== '') {
            $baseQuery->search($searchValue);
        }

        $recordsFiltered = ($searchValue !== '' || $hasCategoryFilter || $hasUpcomingFilter || $hasStatusFilter)
            ? (clone $baseQuery)->count()
            : $recordsTotal;

        $columnMap = [
            1 => 'category_name',
            2 => 'name',
            3 => 'product_id',
            4 => 'url',
            5 => 'is_upcoming',
            6 => 'is_active',
        ];

        $orderColIdx = $request->input('order.0.column');
        if ($orderColIdx !== null && isset($columnMap[(int) $orderColIdx])) {
            $orderColumn = $columnMap[(int) $orderColIdx];
            $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';

            if ($orderColumn === 'category_name') {
                $baseQuery->orderBy(
                    MediclaimCalculatorCategory::select('name')
                        ->whereColumn('mediclaim_calculator_categories.id', 'mediclaim_calculator_products.category_id')
                        ->limit(1),
                    $orderDir
                )->orderBy('id', 'asc');
            } else {
                $baseQuery->orderBy($orderColumn, $orderDir)->orderBy('id', 'asc');
            }
        } else {
            $baseQuery->ordered();
        }

        $products = $baseQuery->skip($start)->take($length)->get();
        $csrfToken = e(csrf_token());

        $data = [];
        foreach ($products as $index => $product) {
            $id = (int) $product->id;
            $categoryName = optional($product->category)->name ? e($product->category->name) : '&mdash;';
            $safeName = e($product->name);
            $safeProductId = e($product->product_id);
            $resolvedUrl = $product->effective_url;
            $usesCategoryUrl = empty(trim((string) $product->url)) && !empty($resolvedUrl);

            if ($resolvedUrl) {
                $urlHtml = '<a href="' . e($resolvedUrl) . '" target="_blank" rel="noopener noreferrer">'
                    . e(Str::limit($resolvedUrl, 50)) . ' <i class="ft-external-link ml-1 font-small-2"></i></a>';
                if ($usesCategoryUrl) {
                    $urlHtml .= ' <span class="badge badge-light border ml-1" style="font-size:10px;">Category Default</span>';
                }
            } else {
                $urlHtml = '<span class="text-muted">&mdash;</span>';
            }

            $upcomingChecked = $product->is_upcoming ? 'checked' : '';
            $upcomingBadgeClass = $product->is_upcoming ? 'badge-primary' : 'badge-secondary';
            $upcomingBadgeText = $product->is_upcoming ? 'Upcoming' : 'Live';

            $upcomingHtml = '<div class="custom-control custom-switch custom-control-inline mb-1 mb-xl-0" '
                . 'style="display:inline-flex; justify-content:center; align-items:center;">'
                . '<input type="checkbox" class="custom-control-input mcp-upcoming-switch" '
                . 'id="mcp-upcoming-switch-' . $id . '" data-id="' . $id . '" ' . $upcomingChecked . ' style="cursor:pointer;">'
                . '<label class="custom-control-label mr-1" for="mcp-upcoming-switch-' . $id . '" style="cursor:pointer;">'
                . '<span class="badge ' . $upcomingBadgeClass . '" id="mcp-upcoming-badge-' . $id . '" style="font-size: 11px;">'
                . $upcomingBadgeText . '</span></label></div>';

            $statusChecked = $product->is_active ? 'checked' : '';
            $statusBadgeClass = $product->is_active ? 'badge-success' : 'badge-danger';
            $statusBadgeText = $product->is_active ? 'Visible' : 'Hidden';

            $statusHtml = '<div class="custom-control custom-switch custom-control-inline mb-1 mb-xl-0" '
                . 'style="display:inline-flex; justify-content:center; align-items:center;">'
                . '<input type="checkbox" class="custom-control-input mcp-status-switch" '
                . 'id="mcp-status-switch-' . $id . '" data-id="' . $id . '" ' . $statusChecked . ' style="cursor:pointer;">'
                . '<label class="custom-control-label mr-1" for="mcp-status-switch-' . $id . '" style="cursor:pointer;">'
                . '<span class="badge ' . $statusBadgeClass . '" id="mcp-status-badge-' . $id . '" style="font-size: 11px;">'
                . $statusBadgeText . '</span></label></div>';

            $editUrl = e(route('admin.mediclaim_calculator.products.edit', $id));
            $deleteUrl = e(route('admin.mediclaim_calculator.products.destroy', $id));

            $actionHtml = '<a href="' . $editUrl . '" data-toggle="tooltip" title="Edit">'
                . '<i class="ft-edit-2 font-medium-3 mr-2"></i></a>'
                . '<form action="' . $deleteUrl . '" method="POST" class="d-inline">'
                . '<input type="hidden" name="_token" value="' . $csrfToken . '">'
                . '<input type="hidden" name="_method" value="DELETE">'
                . '<button type="submit" style="background:none;border:none;color:#ff4961;cursor:pointer;" '
                . 'onclick="return confirm(\'Permanently delete this product? This cannot be undone.\')" '
                . 'data-toggle="tooltip" title="Delete"><i class="ft-trash-2 font-medium-3"></i></button>'
                . '</form>';

            $srHtml = '<span class="d-inline-flex align-items-center justify-content-center">'
                . '<i class="ft-menu drag-handle mr-1" title="Drag to reorder"></i>'
                . '<span class="sr-no-text">' . ($start + $index + 1) . '</span>'
                . '</span>';

            $data[] = [
                'DT_RowAttr' => ['data-id' => $id],
                'sr_no' => $srHtml,
                'category_name' => $categoryName,
                'name' => '<span class="font-weight-bold">' . $safeName . '</span>',
                'product_id' => '<span class="badge badge-light border" style="font-size:12px;">' . $safeProductId . '</span>',
                'url' => '<div style="word-break:break-all;">' . $urlHtml . '</div>',
                'is_upcoming' => $upcomingHtml,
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
        $categories = MediclaimCalculatorCategory::query()
            ->select(['id', 'name', 'is_active'])
            ->ordered()
            ->get();

        $title = 'Add Mediclaim Calculator Product';
        $main_module = $this->main_module;
        $nextOrder = max(1, ((int) MediclaimCalculatorProduct::max('sort_order')) + 1);

        return view('admin.mediclaim_calculator.products.create', compact('categories', 'title', 'main_module', 'nextOrder'));
    }

    public function store(MediclaimCalculatorProductRequest $request)
    {
        $validated = $request->validated();
        $adminId = Auth::guard('admin')->id();

        $product = MediclaimCalculatorProduct::create([
            'category_id' => (int) $validated['category_id'],
            'name' => $validated['name'],
            'product_id' => $validated['product_id'],
            'url' => $validated['url'] ?? null,
            'is_upcoming' => (bool) (int) ($validated['is_upcoming'] ?? 0),
            'is_active' => (bool) (int) $validated['is_active'],
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'created_by' => $adminId,
            'updated_by' => $adminId,
        ]);

        $this->writeAuditLog($request, 'Add', 'Mediclaim calculator product created.', [], $product->toArray(), 'Product Record ID: ' . $product->id);

        return redirect()
            ->route('admin.mediclaim_calculator.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = MediclaimCalculatorProduct::findOrFail($id);
        $categories = MediclaimCalculatorCategory::query()
            ->select(['id', 'name', 'is_active'])
            ->ordered()
            ->get();

        $title = 'Edit Mediclaim Calculator Product';
        $main_module = $this->main_module;

        return view('admin.mediclaim_calculator.products.edit', compact('product', 'categories', 'title', 'main_module'));
    }

    public function update(MediclaimCalculatorProductRequest $request, $id)
    {
        $product = MediclaimCalculatorProduct::findOrFail($id);
        $validated = $request->validated();
        $oldData = $product->toArray();

        $product->update([
            'category_id' => (int) $validated['category_id'],
            'name' => $validated['name'],
            'product_id' => $validated['product_id'],
            'url' => $validated['url'] ?? null,
            'is_upcoming' => (bool) (int) ($validated['is_upcoming'] ?? 0),
            'is_active' => (bool) (int) $validated['is_active'],
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'updated_by' => Auth::guard('admin')->id(),
        ]);

        $this->writeAuditLog($request, 'Update', 'Mediclaim calculator product updated.', $oldData, $product->fresh()->toArray(), 'Product Record ID: ' . $product->id);

        return redirect()
            ->route('admin.mediclaim_calculator.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $product = MediclaimCalculatorProduct::findOrFail($id);
        $oldData = $product->toArray();

        $product->delete();

        $this->writeAuditLog($request, 'Delete', 'Mediclaim calculator product deleted.', $oldData, [], 'Product Record ID: ' . $id);

        return redirect()
            ->route('admin.mediclaim_calculator.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $id = (int) $request->input('id');
        $product = MediclaimCalculatorProduct::find($id);

        if (!$product) {
            return response()->json([
                'code' => 0,
                'message' => 'Product not found.',
            ], 404);
        }

        $oldData = $product->toArray();
        $product->is_active = !$product->is_active;
        $product->updated_by = Auth::guard('admin')->id();
        $product->save();

        $this->writeAuditLog(
            $request,
            'Update',
            'Mediclaim calculator product visibility toggled.',
            $oldData,
            $product->toArray(),
            'Product Record ID: ' . $product->id
        );

        return response()->json([
            'code' => 1,
            'is_active' => $product->is_active,
            'message' => 'Product is now ' . ($product->is_active ? 'Visible' : 'Hidden') . '.',
        ]);
    }

    public function toggleUpcoming(Request $request): JsonResponse
    {
        $id = (int) $request->input('id');
        $product = MediclaimCalculatorProduct::find($id);

        if (!$product) {
            return response()->json([
                'code' => 0,
                'message' => 'Product not found.',
            ], 404);
        }

        $oldData = $product->toArray();
        $product->is_upcoming = !$product->is_upcoming;
        $product->updated_by = Auth::guard('admin')->id();
        $product->save();

        $this->writeAuditLog(
            $request,
            'Update',
            'Mediclaim calculator product upcoming status toggled.',
            $oldData,
            $product->toArray(),
            'Product Record ID: ' . $product->id
        );

        return response()->json([
            'code' => 1,
            'is_upcoming' => $product->is_upcoming,
            'message' => 'Product marked as ' . ($product->is_upcoming ? 'Upcoming' : 'Live') . '.',
        ]);
    }

    /**
     * Persist drag-and-drop sort order for products (globally or within a single category)
     * using a single atomic bulk UPDATE.
     */
    public function reorder(Request $request, MediclaimCalculatorCacheService $cache): JsonResponse
    {
        $validated = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1', 'max:200'],
            'ordered_ids.*' => ['required', 'integer', 'distinct', 'exists:mediclaim_calculator_products,id'],
            'start' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['nullable', 'integer', 'exists:mediclaim_calculator_categories,id'],
        ]);

        $orderedIds = array_map('intval', $validated['ordered_ids']);
        $start = max(0, (int) ($validated['start'] ?? 0));
        $categoryId = isset($validated['category_id']) ? (int) $validated['category_id'] : null;

        $scopeQuery = MediclaimCalculatorProduct::query()->ordered();
        if ($categoryId !== null) {
            $scopeQuery->where('category_id', $categoryId);
        }

        $allIds = $scopeQuery->pluck('id')->map(fn ($id) => (int) $id)->all();

        if ($categoryId !== null) {
            // Reject IDs that do not belong to the specified category scope.
            $validLookup = array_flip($allIds);
            foreach ($orderedIds as $id) {
                if (!isset($validLookup[$id])) {
                    return response()->json([
                        'code' => 0,
                        'message' => 'One or more products do not belong to the selected category.',
                    ], 422);
                }
            }
        }

        if (empty($allIds)) {
            return response()->json(['code' => 1, 'message' => 'Nothing to reorder.']);
        }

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

            $sql = 'UPDATE mediclaim_calculator_products '
                . 'SET sort_order = CASE id ' . implode(' ', $cases) . ' END, '
                . 'updated_by = ?, updated_at = ? '
                . 'WHERE id IN (' . implode(',', $idPlaceholders) . ')';

            DB::update($sql, array_merge($bindings, $remaining));
        });

        $cache->flush();

        $this->writeAuditLog(
            $request,
            'Reorder',
            'Mediclaim calculator products reordered.',
            [],
            ['ordered_ids' => $orderedIds, 'start' => $start, 'category_id' => $categoryId]
        );

        return response()->json([
            'code' => 1,
            'message' => 'Product order updated successfully.',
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

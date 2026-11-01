<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppActivityLog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AppUsageController extends Controller
{
    protected string $main_module = 'AppUsage';

    /**
     * Display the App Usage Analytics Dashboard.
     */
    public function index(Request $request)
    {
        $dateFrom   = $request->input('date_from', Carbon::now()->subDays(29)->toDateString());
        $dateTo     = $request->input('date_to', Carbon::now()->toDateString());
        $moduleName = $request->input('module_name');
        $search     = $request->input('search');

        // Base query with indexes on (logged_at, module_name)
        $baseQuery = AppActivityLog::query()
            ->dateRange($dateFrom, $dateTo)
            ->module($moduleName);

        // Summary KPIs
        $totalEvents = (clone $baseQuery)->count();

        $uniqueUsers = (clone $baseQuery)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        $topModule = (clone $baseQuery)
            ->selectRaw('module_name, COUNT(*) as count')
            ->groupBy('module_name')
            ->orderByDesc('count')
            ->first();

        $todayCount = AppActivityLog::whereDate('logged_at', Carbon::today())->count();

        // Daily Activity Trend for Area/Line Chart
        $dailyActivity = (clone $baseQuery)
            ->selectRaw('DATE(logged_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // Module Breakdown for Doughnut Chart & Distinct Modules List
        $moduleBreakdown = (clone $baseQuery)
            ->selectRaw('module_name, COUNT(*) as count')
            ->groupBy('module_name')
            ->orderByDesc('count')
            ->get();

        // Distinct module names with counts and detailed navigation drill-down
        $moduleDrilldown = $this->getModuleDrilldown($baseQuery, $moduleBreakdown, $totalEvents);

        // Top Navigation Screens for Horizontal Bar Chart (kept for compatibility)
        $topNavigations = (clone $baseQuery)
            ->whereNotNull('module_navigation')
            ->where('module_navigation', '!=', '')
            ->selectRaw('module_name, module_navigation, COUNT(*) as count')
            ->groupBy('module_name', 'module_navigation')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // Detailed Activity Logs with Eager Loading (optimized column selection)
        $logsQuery = (clone $baseQuery)
            ->with(['user' => function ($q) {
                $q->select('id', 'full_name', 'email_id', 'mobile_number');
            }]);

        if (!empty($search)) {
            $logsQuery->where(function ($q) use ($search) {
                $q->where('module_navigation', 'LIKE', "%{$search}%")
                  ->orWhere('module_name', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('mobile_number', 'LIKE', "%{$search}%")
                         ->orWhere('email_id', 'LIKE', "%{$search}%");
                  });
            });
        }

        $recentLogs = $logsQuery
            ->orderBy('logged_at', 'desc')
            ->paginate(25);

        $recentLogs->appends($request->query());

        // Distinct modules for filter dropdown (cached query)
        $allModules = AppActivityLog::distinct()
            ->whereNotNull('module_name')
            ->where('module_name', '!=', '')
            ->orderBy('module_name')
            ->pluck('module_name');

        return view('admin.app_usage.dashboard', [
            'title'           => 'App Usage Analytics',
            'main_module'     => $this->main_module,
            'dateFrom'        => $dateFrom,
            'dateTo'          => $dateTo,
            'moduleName'      => $moduleName,
            'search'          => $search,
            'totalEvents'     => $totalEvents,
            'uniqueUsers'     => $uniqueUsers,
            'topModule'       => $topModule,
            'todayCount'      => $todayCount,
            'dailyActivity'   => $dailyActivity,
            'moduleBreakdown' => $moduleBreakdown,
            'moduleDrilldown' => $moduleDrilldown,
            'topNavigations'  => $topNavigations,
            'recentLogs'      => $recentLogs,
            'allModules'      => $allModules,
        ]);
    }

    /**
     * Return JSON data for dynamic client-side chart updates.
     */
    public function chartData(Request $request): JsonResponse
    {
        $dateFrom   = $request->input('date_from', Carbon::now()->subDays(29)->toDateString());
        $dateTo     = $request->input('date_to', Carbon::now()->toDateString());
        $moduleName = $request->input('module_name');

        $baseQuery = AppActivityLog::query()
            ->dateRange($dateFrom, $dateTo)
            ->module($moduleName);

        $dailyActivity = (clone $baseQuery)
            ->selectRaw('DATE(logged_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $moduleBreakdown = (clone $baseQuery)
            ->selectRaw('module_name, COUNT(*) as count')
            ->groupBy('module_name')
            ->orderByDesc('count')
            ->get();

        $totalEvents = (clone $baseQuery)->count();
        $uniqueUsers = (clone $baseQuery)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        $topModule = (clone $baseQuery)
            ->selectRaw('module_name, COUNT(*) as count')
            ->groupBy('module_name')
            ->orderByDesc('count')
            ->first();

        $todayCount = AppActivityLog::whereDate('logged_at', Carbon::today())->count();

        // Distinct module names with counts and detailed navigation drill-down
        $moduleDrilldown = $this->getModuleDrilldown($baseQuery, $moduleBreakdown, $totalEvents);

        $topNavigations = (clone $baseQuery)
            ->whereNotNull('module_navigation')
            ->where('module_navigation', '!=', '')
            ->selectRaw('module_name, module_navigation, COUNT(*) as count')
            ->groupBy('module_name', 'module_navigation')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'dailyActivity'   => $dailyActivity,
                'moduleBreakdown' => $moduleBreakdown,
                'moduleDrilldown' => $moduleDrilldown,
                'topNavigations'  => $topNavigations,
                'totalEvents'     => $totalEvents,
                'uniqueUsers'     => $uniqueUsers,
                'topModuleName'   => $topModule ? $topModule->module_name : 'No Data',
                'topModuleCount'  => $topModule ? $topModule->count : 0,
                'todayCount'      => $todayCount,
            ],
        ]);
    }

    /**
     * Build distinct modules breakdown with detailed navigation drill-down metrics.
     */
    protected function getModuleDrilldown($baseQuery, $moduleBreakdown, int $totalEvents)
    {
        $drilldownLogs = (clone $baseQuery)
            ->selectRaw('module_name, COALESCE(NULLIF(module_navigation, ""), "Direct / Root Access") as navigation, COUNT(*) as count')
            ->groupBy('module_name', 'navigation')
            ->orderBy('module_name')
            ->orderByDesc('count')
            ->get();

        $groupedNav = $drilldownLogs->groupBy('module_name');

        return $moduleBreakdown->map(function ($mod) use ($groupedNav, $totalEvents) {
            $modName = $mod->module_name;
            $modTotal = (int) $mod->count;
            $navItems = $groupedNav->get($modName, collect([]));
            $percentOfTotal = $totalEvents > 0 ? round(($modTotal / $totalEvents) * 100, 1) : 0;

            return [
                'module_name'      => $modName,
                'count'            => $modTotal,
                'percent_of_total' => $percentOfTotal,
                'navigation_count' => $navItems->count(),
                'navigations'      => $navItems->map(function ($item) use ($modTotal) {
                    $itemCount = (int) $item->count;
                    $percentOfModule = $modTotal > 0 ? round(($itemCount / $modTotal) * 100, 1) : 0;
                    return [
                        'navigation' => $item->navigation,
                        'count'      => $itemCount,
                        'percent'    => $percentOfModule,
                    ];
                })->values(),
            ];
        })->values();
    }

    /**
     * Server-side DataTables JSON response for high-performance interactive activity table.
     */
    public function datatableData(Request $request): JsonResponse
    {
        $dateFrom   = $request->input('date_from', Carbon::now()->subDays(29)->toDateString());
        $dateTo     = $request->input('date_to', Carbon::now()->toDateString());
        $moduleName = $request->input('module_name');

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 25);
        if ($length < 1 || $length > 100) {
            $length = 25;
        }

        $searchValue = $request->input('search.value');

        $baseQuery = AppActivityLog::query()
            ->dateRange($dateFrom, $dateTo)
            ->module($moduleName);

        $recordsTotal = (clone $baseQuery)->count();

        $searchQuery = clone $baseQuery;
        if (!empty($searchValue)) {
            $searchQuery->where(function ($q) use ($searchValue) {
                $q->where('module_name', 'LIKE', "%{$searchValue}%")
                  ->orWhere('module_navigation', 'LIKE', "%{$searchValue}%")
                  ->orWhereHas('user', function ($uq) use ($searchValue) {
                      $uq->where('full_name', 'LIKE', "%{$searchValue}%")
                         ->orWhere('mobile_number', 'LIKE', "%{$searchValue}%")
                         ->orWhere('email_id', 'LIKE', "%{$searchValue}%");
                  });
            });
        }

        $recordsFiltered = !empty($searchValue) ? $searchQuery->count() : $recordsTotal;

        // Map column indexes to database fields
        $columnMap = [
            0 => 'id',
            1 => 'user_id',
            2 => 'module_name',
            3 => 'module_navigation',
            4 => 'logged_at',
            5 => 'created_at',
        ];

        $orderColIdx = (int) $request->input('order.0.column', 4);
        $orderColumn = $columnMap[$orderColIdx] ?? 'logged_at';
        $orderDir    = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $logs = $searchQuery
            ->with(['user' => function ($q) {
                $q->select('id', 'full_name', 'email_id', 'mobile_number');
            }])
            ->orderBy($orderColumn, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $data = [];
        foreach ($logs as $log) {
            $initial = $log->user ? strtoupper(substr($log->user->full_name ?? 'U', 0, 1)) : 'G';
            $userName = $log->user ? e($log->user->full_name) : 'Guest / Deleted User';

            $userContact = '';
            if ($log->user && $log->user->mobile_number) {
                $userContact = '<i class="ft-phone font-small-1"></i> ' . e($log->user->mobile_number);
            } elseif ($log->user && $log->user->email_id) {
                $userContact = '<i class="ft-mail font-small-1"></i> ' . e($log->user->email_id);
            } else {
                $userContact = 'User ID: ' . ($log->user_id ?? 'N/A');
            }

            $userHtml = '<div class="d-flex align-items-center">'
                . '<div class="user-avatar-circle">' . $initial . '</div>'
                . '<div>'
                . '<span class="font-weight-bold text-dark d-block text-truncate" style="max-width: 180px;">' . $userName . '</span>'
                . '<small class="text-muted">' . $userContact . '</small>'
                . '</div>'
                . '</div>';

            $moduleHtml = '<span class="badge-module"><i class="ft-folder mr-1"></i>' . e($log->module_name) . '</span>';

            $navHtml = $log->module_navigation
                ? '<span class="badge-nav"><i class="ft-corner-down-right mr-1 text-muted"></i>' . e($log->module_navigation) . '</span>'
                : '<span class="text-muted font-italic small">- None -</span>';

            $loggedAtFormatted = $log->logged_at ? $log->logged_at->format('d M Y, h:i A') : 'N/A';
            $loggedAtAgo       = $log->logged_at ? $log->logged_at->diffForHumans() : '';
            $loggedAtHtml      = '<span class="text-dark font-weight-bold d-block">' . $loggedAtFormatted . '</span>'
                . '<small class="text-muted">' . $loggedAtAgo . '</small>';

            $createdAtHtml = '<span class="text-muted small">' . ($log->created_at ? $log->created_at->format('d M Y, h:i:s A') : 'N/A') . '</span>';

            $data[] = [
                'id'                => '<span class="text-muted font-weight-bold">#' . $log->id . '</span>',
                'user'              => $userHtml,
                'module_name'       => $moduleHtml,
                'module_navigation' => $navHtml,
                'logged_at'         => $loggedAtHtml,
                'created_at'        => $createdAtHtml,
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    /**
     * Stream CSV export of filtered logs with low memory footprint.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $dateFrom   = $request->input('date_from', Carbon::now()->subDays(29)->toDateString());
        $dateTo     = $request->input('date_to', Carbon::now()->toDateString());
        $moduleName = $request->input('module_name');
        $fileName   = 'app_activity_logs_' . date('Y_m_d_His') . '.csv';

        $query = AppActivityLog::query()
            ->dateRange($dateFrom, $dateTo)
            ->module($moduleName)
            ->with(['user' => function ($q) {
                $q->select('id', 'full_name', 'email_id', 'mobile_number');
            }])
            ->orderBy('logged_at', 'desc');

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // CSV Header
            fputcsv($handle, [
                'Log ID',
                'User ID',
                'User Name',
                'Mobile Number',
                'Email',
                'Module Name',
                'Screen / Navigation',
                'App Logged At',
                'Recorded At',
            ]);

            // Chunk in batches of 500 to keep memory low
            $query->chunk(500, function ($logs) use ($handle) {
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        $log->id,
                        $log->user_id ?? 'N/A',
                        $log->user ? $log->user->full_name : 'Guest / Deleted User',
                        $log->user ? $log->user->mobile_number : '',
                        $log->user ? $log->user->email_id : '',
                        $log->module_name,
                        $log->module_navigation ?? 'N/A',
                        $log->logged_at ? $log->logged_at->format('Y-m-d H:i:s') : '',
                        $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '',
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}

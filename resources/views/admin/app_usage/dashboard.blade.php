@extends('admin.page')

@section('title', 'App Usage Analytics')

@section('extra_css')
<!-- DataTables Bootstrap 4 & Responsive CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<style>
    /* Global Card & Container Enhancements */
    .kpi-card {
        border-radius: 14px;
        transition: transform 0.25s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
        overflow: hidden;
        border: none;
        position: relative;
    }
    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15) !important;
    }
    .kpi-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .chart-card {
        border-radius: 14px;
        border: 1px solid #edf2f7;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
        background: #ffffff;
    }
    .chart-card .card-header {
        background: transparent;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.15rem 1.4rem;
    }
    .chart-container-trend, .chart-container-module {
        height: 330px;
        position: relative;
    }

    /* Modern Filter Panel */
    .filter-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    }
    .filter-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.9rem 1.4rem;
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
    }
    .form-control-custom {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 13.5px;
        padding: 0.55rem 0.85rem;
        height: auto;
        color: #1e293b;
        background-color: #fff;
        transition: all 0.2s ease-in-out;
    }
    .form-control-custom:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }
    .filter-label {
        font-weight: 600;
        font-size: 12px;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
    }
    .filter-label i {
        font-size: 14px;
        margin-right: 5px;
        color: #6366f1;
    }

    /* Preset Chips Scrollable Container */
    .preset-scroll-container {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        padding-bottom: 2px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
    }
    .preset-chip {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        padding: 5px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.18s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
    }
    .preset-chip:hover {
        background: #eef2ff;
        color: #4f46e5;
        border-color: #c7d2fe;
    }
    .preset-chip.active {
        background: #4f46e5;
        color: #ffffff !important;
        border-color: #4f46e5;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.35);
    }

    /* Module Drill-Down Styles */
    .drilldown-module-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
        background: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .drilldown-module-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    }
    .drilldown-module-card.expanded {
        border-color: #c7d2fe;
        box-shadow: 0 6px 18px rgba(99, 102, 241, 0.08);
    }
    .drilldown-header {
        padding: 13px 18px;
        background: #ffffff;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.15s ease;
    }
    .drilldown-header:hover {
        background-color: #f8fafc;
    }
    .drilldown-chevron {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #f1f5f9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: #64748b;
        transition: transform 0.25s ease, background-color 0.2s ease, color 0.2s ease;
        flex-shrink: 0;
    }
    .drilldown-module-card.expanded .drilldown-chevron {
        transform: rotate(90deg);
        background: #4f46e5;
        color: #ffffff;
    }
    .module-icon-circle {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #e0e7ff 0%, #ede9fe 100%);
        color: #4f46e5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .progress-bar-total {
        height: 8px;
        border-radius: 6px;
        background: #f1f5f9;
        overflow: hidden;
        width: 130px;
    }
    .progress-fill-total {
        height: 100%;
        border-radius: 6px;
        background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);
        transition: width 0.4s ease;
    }
    .progress-bar-nav {
        height: 6px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
        min-width: 80px;
        max-width: 150px;
    }
    .progress-fill-nav {
        height: 100%;
        border-radius: 4px;
        background: #10b981;
        transition: width 0.3s ease;
    }
    .drilldown-body {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 0;
    }
    .drilldown-table {
        margin-bottom: 0;
    }
    .drilldown-table thead th {
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
        padding: 8px 16px;
    }
    .drilldown-table tbody td {
        padding: 10px 16px;
        vertical-align: middle;
        border-top: 1px solid #edf2f7;
        font-size: 13px;
    }
    .drilldown-table tbody tr:hover {
        background-color: #ffffff;
    }

    /* Badges & Tables */
    .badge-module {
        background: #e0e7ff;
        color: #3730a3;
        font-weight: 600;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11.5px;
        display: inline-flex;
        align-items: center;
    }
    .badge-nav {
        background: #f1f5f9;
        color: #334155;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11.5px;
        padding: 4px 8px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        word-break: break-all;
    }
    .user-avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        color: #fff;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        font-size: 13.5px;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(99, 102, 241, 0.25);
    }

    /* DataTables Enhancements */
    div.dataTables_wrapper div.dataTables_filter {
        text-align: right;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        font-size: 13px;
        margin-left: 8px;
        outline: none;
    }
    div.dataTables_wrapper div.dataTables_filter input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }
    div.dataTables_wrapper div.dataTables_length select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 4px 10px;
        font-size: 13px;
    }
    .table.dataTable {
        border-collapse: separate !important;
        border-spacing: 0;
        width: 100% !important;
        margin-top: 10px !important;
        margin-bottom: 15px !important;
    }
    .table.dataTable thead th {
        border-bottom: 2px solid #e2e8f0;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        background: #f8fafc;
    }
    .table.dataTable tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        font-size: 13.5px;
    }
    .table.dataTable tbody tr:hover {
        background-color: #f8fafc;
    }
    .page-item.active .page-link {
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.35);
    }
    .page-link {
        border-radius: 6px !important;
        margin: 0 2px;
        color: #475569;
    }
    div.dataTables_processing {
        background: rgba(255, 255, 255, 0.85) !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08) !important;
        color: #4f46e5 !important;
        font-weight: 600 !important;
        padding: 15px !important;
    }

    /* Mobile Responsiveness Rules */
    @media (max-width: 767.98px) {
        .chart-container-trend, .chart-container-module {
            height: 260px;
        }
        .header-actions {
            margin-top: 10px;
            width: 100%;
            display: flex;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 6px;
        }
        .header-actions .btn {
            flex: 1 1 auto;
        }
        .filter-buttons-col {
            margin-top: 10px;
        }
        div.dataTables_wrapper div.dataTables_length,
        div.dataTables_wrapper div.dataTables_filter {
            text-align: left;
            margin-bottom: 10px;
        }
        div.dataTables_wrapper div.dataTables_filter input {
            width: 100%;
            margin-left: 0;
            margin-top: 4px;
        }
        .kpi-card h2, .kpi-card h3 {
            font-size: 1.6rem;
        }
        .progress-bar-total {
            width: 80px;
        }
    }
</style>
@stop

@section('content_header')
<div class="row align-items-center mb-3">
    <div class="col-lg-7 col-md-12 col-12">
        <h3 class="content-header-title mb-0 d-inline-block font-weight-bold" style="color: #1e293b; font-size: 1.55rem;">
            <i class="ft-activity text-primary mr-2"></i>App Usage Analytics
        </h3>
        <p class="text-muted mb-0 small mt-1">Real-time user interactions, screen views, and telemetry from the mobile application</p>
    </div>
    <div class="col-lg-5 col-md-12 col-12 text-lg-right header-actions mt-2 mt-lg-0">
        <a id="btnExportCsv" href="{{ route('app_usage_admin.export', request()->query()) }}" class="btn btn-outline-primary btn-sm shadow-sm font-weight-bold">
            <i class="ft-download mr-1"></i> Export to CSV
        </a>
        <button type="button" class="btn btn-light btn-sm shadow-sm font-weight-bold ml-1" onclick="reloadAllDashboardData()" title="Refresh Dashboard">
            <i class="ft-refresh-cw mr-1"></i> Refresh
        </button>
    </div>
</div>
@stop

@section('content')
<div class="content-body">

    <!-- Filters Section -->
    <div class="card filter-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center">
                <i class="ft-sliders text-primary mr-2" style="font-size: 16px;"></i>
                <span class="font-weight-bold text-dark" style="font-size: 14px;">Filter & Time Controls</span>
            </div>
            <div class="mt-1 mt-sm-0">
                <span id="activeFilterBadge" class="badge badge-light text-primary border px-2 py-1" style="font-size: 11.5px;">
                    <i class="ft-calendar mr-1"></i>
                    <span id="badgeDateText">{{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} – {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</span>
                </span>
            </div>
        </div>

        <div class="card-body p-3 p-md-4">
            <form id="filterForm" onsubmit="handleFilterSubmit(event)">
                <!-- Row 1: Filters Grid -->
                <div class="row">
                    <!-- From Date -->
                    <div class="col-12 col-sm-6 col-md-3 col-lg-3 mb-3">
                        <label class="filter-label">
                            <i class="ft-calendar"></i> From Date
                        </label>
                        <input type="date" name="date_from" id="date_from" class="form-control form-control-custom" value="{{ $dateFrom }}" required>
                    </div>

                    <!-- To Date -->
                    <div class="col-12 col-sm-6 col-md-3 col-lg-3 mb-3">
                        <label class="filter-label">
                            <i class="ft-calendar"></i> To Date
                        </label>
                        <input type="date" name="date_to" id="date_to" class="form-control form-control-custom" value="{{ $dateTo }}" required>
                    </div>

                    <!-- Module Dropdown -->
                    <div class="col-12 col-sm-6 col-md-3 col-lg-3 mb-3">
                        <label class="filter-label">
                            <i class="ft-folder"></i> Filter Module
                        </label>
                        <select name="module_name" id="module_name" class="form-control form-control-custom">
                            <option value="">All Modules ({{ $allModules->count() }})</option>
                            @foreach($allModules as $module)
                                <option value="{{ $module }}" {{ $moduleName == $module ? 'selected' : '' }}>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-12 col-sm-6 col-md-3 col-lg-3 mb-3 d-flex align-items-end filter-buttons-col">
                        <div class="w-100 d-flex gap-2">
                            <button type="submit" id="btnApplyFilter" class="btn btn-primary btn-sm flex-fill shadow-sm font-weight-bold py-2">
                                <i class="ft-filter mr-1"></i> Apply
                            </button>
                            <button type="button" class="btn btn-light btn-sm shadow-sm border font-weight-bold px-3 py-2" onclick="resetFilters()">
                                <i class="ft-rotate-ccw"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Row 2: Quick Date Presets -->
                <div class="pt-2 border-top d-flex align-items-center flex-wrap">
                    <span class="text-muted font-weight-bold mr-2 mb-1" style="font-size: 12px;">Quick Ranges:</span>
                    <div class="preset-scroll-container mb-1">
                        <a href="javascript:;" class="preset-chip" data-preset="today" onclick="selectPreset('today')">Today</a>
                        <a href="javascript:;" class="preset-chip" data-preset="yesterday" onclick="selectPreset('yesterday')">Yesterday</a>
                        <a href="javascript:;" class="preset-chip" data-preset="last7" onclick="selectPreset('last7')">Last 7 Days</a>
                        <a href="javascript:;" class="preset-chip" data-preset="last30" onclick="selectPreset('last30')">Last 30 Days</a>
                        <a href="javascript:;" class="preset-chip" data-preset="thisMonth" onclick="selectPreset('thisMonth')">This Month</a>
                        <a href="javascript:;" class="preset-chip" data-preset="allTime" onclick="selectPreset('allTime')">All Time</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 4 KPI Summary Cards -->
    <div class="row mb-4">
        <!-- Total Events -->
        <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card kpi-card gradient-purple-love text-white shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="min-width: 0;">
                            <span class="text-uppercase font-small-2 font-weight-bold text-white-50 d-block">Total Events</span>
                            <h2 class="font-weight-bold text-white mb-0 mt-1" id="kpiTotalEvents">{{ number_format($totalEvents) }}</h2>
                            <span class="font-small-2 text-white-50">Logged interactions</span>
                        </div>
                        <div class="kpi-icon ml-2">
                            <i class="ft-activity text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Users -->
        <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card kpi-card gradient-ibiza-sunset text-white shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="min-width: 0;">
                            <span class="text-uppercase font-small-2 font-weight-bold text-white-50 d-block">Active Users</span>
                            <h2 class="font-weight-bold text-white mb-0 mt-1" id="kpiUniqueUsers">{{ number_format($uniqueUsers) }}</h2>
                            <span class="font-small-2 text-white-50">Distinct engaged</span>
                        </div>
                        <div class="kpi-icon ml-2">
                            <i class="ft-users text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Module -->
        <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card kpi-card gradient-mint text-white shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="min-width: 0; max-width: 70%;">
                            <span class="text-uppercase font-small-2 font-weight-bold text-white-50 d-block">Top Module</span>
                            <h3 class="font-weight-bold text-white mb-0 mt-1 text-truncate" id="kpiTopModuleTitle" title="{{ $topModule->module_name ?? 'None' }}">
                                {{ $topModule ? $topModule->module_name : 'No Data' }}
                            </h3>
                            <span class="font-small-2 text-white-50" id="kpiTopModuleCount">
                                {{ $topModule ? number_format($topModule->count) . ' accesses' : 'No records' }}
                            </span>
                        </div>
                        <div class="kpi-icon ml-2">
                            <i class="ft-award text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Count -->
        <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card kpi-card gradient-king-yna text-white shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="min-width: 0;">
                            <span class="text-uppercase font-small-2 font-weight-bold text-white-50 d-block">Today's Logs</span>
                            <h2 class="font-weight-bold text-white mb-0 mt-1" id="kpiTodayCount">{{ number_format($todayCount) }}</h2>
                            <span class="font-small-2 text-white-50">Recorded today</span>
                        </div>
                        <div class="kpi-icon ml-2">
                            <i class="ft-clock text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1: Activity Trend & Module Distribution -->
    <div class="row mb-4">
        <!-- Daily Trend (8 columns on desktop, full width on mobile/tablet) -->
        <div class="col-xl-8 col-lg-12 col-12 mb-3 mb-xl-0">
            <div class="card chart-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h5 class="card-title font-weight-bold mb-0 text-dark">
                            <i class="ft-trending-up text-primary mr-1"></i> Activity Trend Over Time
                        </h5>
                        <small class="text-muted">Daily interaction timeline in the selected period</small>
                    </div>
                    <span class="badge badge-primary badge-pill mt-1 mt-sm-0" id="trendPointCount">{{ $dailyActivity->count() }} Days</span>
                </div>
                <div class="card-body">
                    <div class="chart-container-trend">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Module Share (4 columns on desktop, full width on mobile/tablet) -->
        <div class="col-xl-4 col-lg-12 col-12">
            <div class="card chart-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title font-weight-bold mb-0 text-dark">
                            <i class="ft-pie-chart text-info mr-1"></i> Module Share
                        </h5>
                        <small class="text-muted">Interactions by app module</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container-module">
                        <canvas id="moduleChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Distinct Modules Usage with Navigation Drill-Down -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card chart-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h5 class="card-title font-weight-bold mb-0 text-dark">
                            <i class="ft-grid text-primary mr-1"></i> Module Usage & Navigation Breakdown
                        </h5>
                        <small class="text-muted">Distinct active modules with detailed drill-down navigation metrics</small>
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mt-2 mt-sm-0">
                        <input type="text" id="drilldownSearch" class="form-control form-control-sm mr-2" placeholder="Search module or screen..." style="width: 200px;" oninput="filterDrilldown(this.value)">
                        <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold" onclick="toggleAllDrilldowns(true)">
                            <i class="ft-plus-square mr-1"></i> Expand All
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm font-weight-bold ml-1" onclick="toggleAllDrilldowns(false)">
                            <i class="ft-minus-square mr-1"></i> Collapse All
                        </button>
                        <span class="badge badge-primary badge-pill ml-2" id="drilldownModuleCount">{{ count($moduleDrilldown) }} Modules</span>
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div id="drilldownContainer">
                        @forelse($moduleDrilldown as $index => $mod)
                            <div class="drilldown-module-card" id="drilldown-card-{{ $index }}" data-module="{{ strtolower($mod['module_name']) }}">
                                <div class="drilldown-header d-flex justify-content-between align-items-center flex-wrap" onclick="toggleDrilldown({{ $index }})">
                                    <!-- Left: Icon & Module Title -->
                                    <div class="d-flex align-items-center my-1">
                                        <span class="drilldown-chevron mr-3">
                                            <i class="ft-chevron-right"></i>
                                        </span>
                                        <span class="module-icon-circle mr-2">
                                            <i class="ft-folder"></i>
                                        </span>
                                        <div>
                                            <span class="font-weight-bold text-dark d-inline-block" style="font-size: 15px;">
                                                {{ $mod['module_name'] }}
                                            </span>
                                            <span class="badge badge-light border text-muted ml-2 font-weight-normal px-2 py-1" style="font-size: 11px;">
                                                <i class="ft-layers mr-1"></i>{{ $mod['navigation_count'] }} screens
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Center: Progress of Total -->
                                    <div class="d-none d-lg-flex align-items-center mx-3 my-1">
                                        <div class="progress-bar-total mr-2" title="{{ $mod['percent_of_total'] }}% of all activity">
                                            <div class="progress-fill-total" style="width: {{ min(100, max(5, $mod['percent_of_total'])) }}%;"></div>
                                        </div>
                                        <span class="small text-muted font-weight-bold" style="min-width: 90px;">
                                            {{ $mod['percent_of_total'] }}% of total
                                        </span>
                                    </div>

                                    <!-- Right: Count & Action -->
                                    <div class="d-flex align-items-center my-1 ml-auto ml-sm-0">
                                        <span class="badge badge-primary px-3 py-2 font-weight-bold shadow-sm" style="font-size: 13px; border-radius: 8px;">
                                            <i class="ft-activity mr-1"></i>{{ number_format($mod['count']) }} events
                                        </span>
                                        <span class="text-primary small font-weight-bold ml-2 d-none d-sm-inline">
                                            Drill Down <i class="ft-corner-right-down"></i>
                                        </span>
                                    </div>
                                </div>

                                <!-- Collapsible Drill-Down Body -->
                                <div id="drilldown-body-{{ $index }}" class="drilldown-body collapse">
                                    <div class="table-responsive">
                                        <table class="table table-sm drilldown-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">#</th>
                                                    <th>Screen / Navigation Path</th>
                                                    <th style="width: 220px;">Share within Module</th>
                                                    <th style="width: 140px;" class="text-right">Events</th>
                                                    <th style="width: 100px;" class="text-right">% of Module</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($mod['navigations'] as $navIdx => $nav)
                                                    <tr class="drilldown-row" data-screen="{{ strtolower($nav['navigation']) }}">
                                                        <td class="text-muted font-weight-bold">{{ $navIdx + 1 }}</td>
                                                        <td>
                                                            <span class="badge-nav font-weight-bold">
                                                                <i class="ft-corner-down-right mr-1 text-primary"></i>{{ $nav['navigation'] }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="progress-bar-nav mr-2 flex-grow-1">
                                                                    <div class="progress-fill-nav" style="width: {{ min(100, max(4, $nav['percent'])) }}%;"></div>
                                                                </div>
                                                                <small class="text-muted font-weight-bold">{{ $nav['percent'] }}%</small>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <span class="font-weight-bold text-dark">{{ number_format($nav['count']) }}</span>
                                                        </td>
                                                        <td class="text-right">
                                                            <span class="badge badge-light border text-primary font-weight-bold">
                                                                {{ $nav['percent'] }}%
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted py-3">
                                                            <i class="ft-info mr-1"></i> No distinct sub-screens logged. All activity was logged at module root.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="ft-inbox font-large-2 text-muted mb-2 d-block"></i>
                                <h6 class="text-muted font-weight-bold">No Module Activity in This Period</h6>
                                <p class="text-muted small mb-0">Try adjusting your date range or module filter.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity DataTable -->
    <div class="row">
        <div class="col-12">
            <div class="card chart-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h5 class="card-title font-weight-bold mb-0 text-dark">
                            <i class="ft-list text-warning mr-1"></i> Live Activity Logs
                        </h5>
                        <small class="text-muted">Interactive searchable, sortable, and paginated telemetry logs</small>
                    </div>
                    <div class="mt-1 mt-sm-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="activityTable.ajax.reload()">
                            <i class="ft-refresh-cw mr-1"></i> Reload Table
                        </button>
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div class="table-responsive">
                        <table id="activityDataTable" class="table table-hover table-striped dataTable w-100">
                            <thead>
                                <tr>
                                    <th style="width: 75px;">#ID</th>
                                    <th>User</th>
                                    <th>Module Name</th>
                                    <th>Screen / Navigation</th>
                                    <th>App Logged At</th>
                                    <th style="width: 140px;">Recorded At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Loaded via DataTables Server-Side AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@stop

@section('extra_js')
<!-- Chart.js 4.x CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<!-- DataTables Core & Responsive JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<script>
    var trendChart = null;
    var moduleChart = null;
    var activityTable = null;

    document.addEventListener("DOMContentLoaded", function () {
        // Highlight active preset chip if dates match
        evaluateActivePreset();

        // 1. Initialize DataTable with Server-Side Processing
        initActivityDataTable();

        // 2. Initialize Trend & Module Charts
        initCharts(
            {!! json_encode($dailyActivity->pluck('date')) !!},
            {!! json_encode($dailyActivity->pluck('count')) !!},
            {!! json_encode($moduleBreakdown->pluck('module_name')) !!},
            {!! json_encode($moduleBreakdown->pluck('count')) !!}
        );
    });

    /**
     * Initialize DataTables with server-side processing
     */
    function initActivityDataTable() {
        activityTable = $('#activityDataTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[4, 'desc']], // Sort by Logged At by default
            ajax: {
                url: "{{ route('app_usage_admin.datatable') }}",
                type: "GET",
                data: function (d) {
                    d.date_from = document.getElementById('date_from').value;
                    d.date_to = document.getElementById('date_to').value;
                    d.module_name = document.getElementById('module_name').value;
                }
            },
            columns: [
                { data: 'id', name: 'id', orderable: true },
                { data: 'user', name: 'user_id', orderable: false },
                { data: 'module_name', name: 'module_name', orderable: true },
                { data: 'module_navigation', name: 'module_navigation', orderable: true },
                { data: 'logged_at', name: 'logged_at', orderable: true },
                { data: 'created_at', name: 'created_at', orderable: true }
            ],
            language: {
                processing: '<div class="spinner-border text-primary spinner-border-sm mr-2" role="status"></div> Loading activity logs...',
                search: "_INPUT_",
                searchPlaceholder: "Search user, screen...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ logs",
                infoEmpty: "No activity logs available",
                infoFiltered: "(filtered from _MAX_ total)",
                emptyTable: "No activity logs match the selected criteria.",
                zeroRecords: "No matching activity records found.",
                paginate: {
                    first: "«",
                    previous: "‹",
                    next: "›",
                    last: "»"
                }
            }
        });
    }

    /**
     * Toggle drill-down panel for a specific module card
     */
    function toggleDrilldown(index) {
        var card = document.getElementById('drilldown-card-' + index);
        var body = document.getElementById('drilldown-body-' + index);
        if (!card || !body) return;

        if (body.classList.contains('show')) {
            $(body).collapse('hide');
            card.classList.remove('expanded');
        } else {
            $(body).collapse('show');
            card.classList.add('expanded');
        }
    }

    /**
     * Expand or Collapse all drill-down panels
     */
    function toggleAllDrilldowns(expand) {
        document.querySelectorAll('.drilldown-module-card').forEach(function (card) {
            var body = card.querySelector('.drilldown-body');
            if (!body) return;

            if (expand) {
                $(body).collapse('show');
                card.classList.add('expanded');
            } else {
                $(body).collapse('hide');
                card.classList.remove('expanded');
            }
        });
    }

    /**
     * Filter drilldown list in real-time
     */
    function filterDrilldown(query) {
        var q = (query || '').trim().toLowerCase();
        var cards = document.querySelectorAll('.drilldown-module-card');
        var visibleCount = 0;

        cards.forEach(function (card) {
            var modName = (card.getAttribute('data-module') || '').toLowerCase();
            var rows = card.querySelectorAll('.drilldown-row');
            var matchedRows = 0;

            rows.forEach(function (row) {
                var screen = (row.getAttribute('data-screen') || '').toLowerCase();
                if (q === '' || screen.indexOf(q) !== -1 || modName.indexOf(q) !== -1) {
                    row.style.display = '';
                    matchedRows++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (q === '' || modName.indexOf(q) !== -1 || matchedRows > 0) {
                card.style.display = '';
                visibleCount++;
                if (q !== '' && matchedRows > 0) {
                    var body = card.querySelector('.drilldown-body');
                    if (body) $(body).collapse('show');
                    card.classList.add('expanded');
                }
            } else {
                card.style.display = 'none';
            }
        });

        var countBadge = document.getElementById('drilldownModuleCount');
        if (countBadge) {
            countBadge.textContent = visibleCount + ' Modules';
        }
    }

    /**
     * Handle Filter Form Submit (AJAX without full page reload)
     */
    function handleFilterSubmit(e) {
        if (e) e.preventDefault();
        reloadAllDashboardData();
    }

    /**
     * Reload all dashboard components (DataTable, Charts, Drill-Down, KPIs)
     */
    function reloadAllDashboardData() {
        var dateFrom = document.getElementById('date_from').value;
        var dateTo = document.getElementById('date_to').value;
        var moduleName = document.getElementById('module_name').value;

        // Validation: date_from must be <= date_to
        if (dateFrom && dateTo && dateFrom > dateTo) {
            alert('Start Date cannot be greater than End Date.');
            return;
        }

        // Show loading state on Apply button
        var btn = document.getElementById('btnApplyFilter');
        var originalHtml = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm mr-1"></span> Applying...';
        btn.disabled = true;

        // Update active filter badge text
        updateFilterBadgeText(dateFrom, dateTo);

        // Update Export CSV Link with current filters
        var exportUrl = new URL("{{ route('app_usage_admin.export') }}", window.location.origin);
        exportUrl.searchParams.set('date_from', dateFrom);
        exportUrl.searchParams.set('date_to', dateTo);
        if (moduleName) exportUrl.searchParams.set('module_name', moduleName);
        document.getElementById('btnExportCsv').href = exportUrl.toString();

        // 1. Reload DataTable
        if (activityTable) {
            activityTable.ajax.reload(null, false);
        }

        // 2. Fetch Chart, KPI, & Drill-Down Data via AJAX
        var chartDataUrl = new URL("{{ route('app_usage_admin.chart_data') }}", window.location.origin);
        chartDataUrl.searchParams.set('date_from', dateFrom);
        chartDataUrl.searchParams.set('date_to', dateTo);
        if (moduleName) chartDataUrl.searchParams.set('module_name', moduleName);

        fetch(chartDataUrl)
            .then(function (res) { return res.json(); })
            .then(function (res) {
                btn.innerHTML = originalHtml;
                btn.disabled = false;

                if (res.status === 'success' && res.data) {
                    var d = res.data;

                    // Update KPIs
                    document.getElementById('kpiTotalEvents').textContent = Number(d.totalEvents).toLocaleString();
                    document.getElementById('kpiUniqueUsers').textContent = Number(d.uniqueUsers).toLocaleString();
                    document.getElementById('kpiTopModuleTitle').textContent = d.topModuleName || 'No Data';
                    document.getElementById('kpiTopModuleCount').textContent = d.topModuleCount ? (Number(d.topModuleCount).toLocaleString() + ' accesses') : 'No records';
                    document.getElementById('kpiTodayCount').textContent = Number(d.todayCount).toLocaleString();

                    // Update Chart Data Points count
                    document.getElementById('trendPointCount').textContent = (d.dailyActivity ? d.dailyActivity.length : 0) + ' Days';

                    // Update Charts
                    var dailyLabels = (d.dailyActivity || []).map(function (x) { return x.date; });
                    var dailyCounts = (d.dailyActivity || []).map(function (x) { return x.count; });

                    var modLabels = (d.moduleBreakdown || []).map(function (x) { return x.module_name; });
                    var modCounts = (d.moduleBreakdown || []).map(function (x) { return x.count; });

                    updateCharts(dailyLabels, dailyCounts, modLabels, modCounts);

                    // Update Module & Navigation Drill-Down list
                    renderModuleDrilldown(d.moduleDrilldown || [], d.totalEvents || 0);

                    // Update URL without reloading page
                    var currentUrl = new URL(window.location.href);
                    currentUrl.searchParams.set('date_from', dateFrom);
                    currentUrl.searchParams.set('date_to', dateTo);
                    if (moduleName) {
                        currentUrl.searchParams.set('module_name', moduleName);
                    } else {
                        currentUrl.searchParams.delete('module_name');
                    }
                    window.history.replaceState({}, '', currentUrl.toString());

                    evaluateActivePreset();
                }
            })
            .catch(function () {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
    }

    /**
     * Dynamically render module drilldown list
     */
    function renderModuleDrilldown(modules, totalEvents) {
        var container = document.getElementById('drilldownContainer');
        var countBadge = document.getElementById('drilldownModuleCount');
        if (!container) return;

        if (countBadge) {
            countBadge.textContent = modules.length + ' Modules';
        }

        if (!modules || modules.length === 0) {
            container.innerHTML = '\
                <div class="text-center py-5">\
                    <i class="ft-inbox font-large-2 text-muted mb-2 d-block"></i>\
                    <h6 class="text-muted font-weight-bold">No Module Activity in This Period</h6>\
                    <p class="text-muted small mb-0">Try adjusting your date range or module filter.</p>\
                </div>';
            return;
        }

        var html = '';
        modules.forEach(function (mod, index) {
            var percentOfTotal = totalEvents > 0 ? ((mod.count / totalEvents) * 100).toFixed(1) : 0;
            var fillWidth = Math.min(100, Math.max(5, percentOfTotal));

            html += '\
            <div class="drilldown-module-card" id="drilldown-card-' + index + '" data-module="' + escapeHtml(mod.module_name.toLowerCase()) + '">\
                <div class="drilldown-header d-flex justify-content-between align-items-center flex-wrap" onclick="toggleDrilldown(' + index + ')">\
                    <div class="d-flex align-items-center my-1">\
                        <span class="drilldown-chevron mr-3">\
                            <i class="ft-chevron-right"></i>\
                        </span>\
                        <span class="module-icon-circle mr-2">\
                            <i class="ft-folder"></i>\
                        </span>\
                        <div>\
                            <span class="font-weight-bold text-dark d-inline-block" style="font-size: 15px;">\
                                ' + escapeHtml(mod.module_name) + '\
                            </span>\
                            <span class="badge badge-light border text-muted ml-2 font-weight-normal px-2 py-1" style="font-size: 11px;">\
                                <i class="ft-layers mr-1"></i>' + (mod.navigations ? mod.navigations.length : 0) + ' screens\
                            </span>\
                        </div>\
                    </div>\
                    <div class="d-none d-lg-flex align-items-center mx-3 my-1">\
                        <div class="progress-bar-total mr-2" title="' + percentOfTotal + '% of all activity">\
                            <div class="progress-fill-total" style="width: ' + fillWidth + '%;"></div>\
                        </div>\
                        <span class="small text-muted font-weight-bold" style="min-width: 90px;">\
                            ' + percentOfTotal + '% of total\
                        </span>\
                    </div>\
                    <div class="d-flex align-items-center my-1 ml-auto ml-sm-0">\
                        <span class="badge badge-primary px-3 py-2 font-weight-bold shadow-sm" style="font-size: 13px; border-radius: 8px;">\
                            <i class="ft-activity mr-1"></i>' + Number(mod.count).toLocaleString() + ' events\
                        </span>\
                        <span class="text-primary small font-weight-bold ml-2 d-none d-sm-inline">\
                            Drill Down <i class="ft-corner-right-down"></i>\
                        </span>\
                    </div>\
                </div>\
                <div id="drilldown-body-' + index + '" class="drilldown-body collapse">\
                    <div class="table-responsive">\
                        <table class="table table-sm drilldown-table mb-0">\
                            <thead>\
                                <tr>\
                                    <th style="width: 50px;">#</th>\
                                    <th>Screen / Navigation Path</th>\
                                    <th style="width: 220px;">Share within Module</th>\
                                    <th style="width: 140px;" class="text-right">Events</th>\
                                    <th style="width: 100px;" class="text-right">% of Module</th>\
                                </tr>\
                            </thead>\
                            <tbody>';

            if (mod.navigations && mod.navigations.length > 0) {
                mod.navigations.forEach(function (nav, navIdx) {
                    var navPercent = nav.percent !== undefined ? nav.percent : (mod.count > 0 ? ((nav.count / mod.count) * 100).toFixed(1) : 0);
                    var navFill = Math.min(100, Math.max(4, navPercent));

                    html += '\
                    <tr class="drilldown-row" data-screen="' + escapeHtml(nav.navigation.toLowerCase()) + '">\
                        <td class="text-muted font-weight-bold">' + (navIdx + 1) + '</td>\
                        <td>\
                            <span class="badge-nav font-weight-bold">\
                                <i class="ft-corner-down-right mr-1 text-primary"></i>' + escapeHtml(nav.navigation) + '\
                            </span>\
                        </td>\
                        <td>\
                            <div class="d-flex align-items-center">\
                                <div class="progress-bar-nav mr-2 flex-grow-1">\
                                    <div class="progress-fill-nav" style="width: ' + navFill + '%;"></div>\
                                </div>\
                                <small class="text-muted font-weight-bold">' + navPercent + '%</small>\
                            </div>\
                        </td>\
                        <td class="text-right">\
                            <span class="font-weight-bold text-dark">' + Number(nav.count).toLocaleString() + '</span>\
                        </td>\
                        <td class="text-right">\
                            <span class="badge badge-light border text-primary font-weight-bold">\
                                ' + navPercent + '%\
                            </span>\
                        </td>\
                    </tr>';
                });
            } else {
                html += '\
                    <tr>\
                        <td colspan="5" class="text-center text-muted py-3">\
                            <i class="ft-info mr-1"></i> No distinct sub-screens logged. All activity was logged at module root.\
                        </td>\
                    </tr>';
            }

            html += '\
                            </tbody>\
                        </table>\
                    </div>\
                </div>\
            </div>';
        });

        container.innerHTML = html;
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    /**
     * Reset Filters to default 30 days
     */
    function resetFilters() {
        var today = new Date();
        var fromDate = new Date();
        fromDate.setDate(today.getDate() - 29);

        document.getElementById('date_from').value = formatDate(fromDate);
        document.getElementById('date_to').value = formatDate(today);
        document.getElementById('module_name').value = '';
        var searchInput = document.getElementById('drilldownSearch');
        if (searchInput) searchInput.value = '';

        reloadAllDashboardData();
    }

    /**
     * Select a Quick Date Preset
     */
    function selectPreset(preset) {
        var today = new Date();
        var fromDate = new Date();
        var toDate = new Date();

        if (preset === 'today') {
            fromDate = today;
            toDate = today;
        } else if (preset === 'yesterday') {
            fromDate.setDate(today.getDate() - 1);
            toDate.setDate(today.getDate() - 1);
        } else if (preset === 'last7') {
            fromDate.setDate(today.getDate() - 6);
            toDate = today;
        } else if (preset === 'last30') {
            fromDate.setDate(today.getDate() - 29);
            toDate = today;
        } else if (preset === 'thisMonth') {
            fromDate = new Date(today.getFullYear(), today.getMonth(), 1);
            toDate = today;
        } else if (preset === 'allTime') {
            fromDate = new Date(2023, 0, 1);
            toDate = today;
        }

        document.getElementById('date_from').value = formatDate(fromDate);
        document.getElementById('date_to').value = formatDate(toDate);

        // Highlight active preset chip immediately
        document.querySelectorAll('.preset-chip').forEach(function (el) {
            el.classList.toggle('active', el.getAttribute('data-preset') === preset);
        });

        reloadAllDashboardData();
    }

    function evaluateActivePreset() {
        var from = document.getElementById('date_from').value;
        var to = document.getElementById('date_to').value;
        var todayStr = formatDate(new Date());

        document.querySelectorAll('.preset-chip').forEach(function (el) {
            el.classList.remove('active');
        });

        if (from === todayStr && to === todayStr) {
            markPresetActive('today');
        } else {
            var d7 = new Date(); d7.setDate(d7.getDate() - 6);
            var d30 = new Date(); d30.setDate(d30.getDate() - 29);
            if (from === formatDate(d7) && to === todayStr) {
                markPresetActive('last7');
            } else if (from === formatDate(d30) && to === todayStr) {
                markPresetActive('last30');
            }
        }
    }

    function markPresetActive(name) {
        var el = document.querySelector('.preset-chip[data-preset="' + name + '"]');
        if (el) el.classList.add('active');
    }

    function formatDate(d) {
        var month = '' + (d.getMonth() + 1);
        var day = '' + d.getDate();
        var year = d.getFullYear();
        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;
        return [year, month, day].join('-');
    }

    function updateFilterBadgeText(from, to) {
        var badge = document.getElementById('badgeDateText');
        if (badge && from && to) {
            badge.textContent = from + ' – ' + to;
        }
    }

    /**
     * Initialize Chart.js instances
     */
    function initCharts(trendLabels, trendCounts, moduleLabels, moduleCounts) {
        // 1. Line/Area Trend Chart
        var ctxTrend = document.getElementById('trendChart');
        if (ctxTrend) {
            trendChart = new Chart(ctxTrend, {
                type: 'line',
                data: {
                    labels: trendLabels.length ? trendLabels : ['No Data'],
                    datasets: [{
                        label: 'Interactions',
                        data: trendCounts.length ? trendCounts : [0],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.12)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#6366f1',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11 }, maxRotation: 45 }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, font: { size: 11 } },
                            grid: { color: 'rgba(226, 232, 240, 0.6)' }
                        }
                    }
                }
            });
        }

        // 2. Module Share Doughnut Chart
        var ctxModule = document.getElementById('moduleChart');
        if (ctxModule) {
            var colorPalette = ['#6366f1', '#a855f7', '#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#ec4899', '#8b5cf6', '#14b8a6', '#64748b'];

            moduleChart = new Chart(ctxModule, {
                type: 'doughnut',
                data: {
                    labels: moduleLabels.length ? moduleLabels : ['No Data'],
                    datasets: [{
                        data: moduleCounts.length ? moduleCounts : [1],
                        backgroundColor: moduleLabels.length ? colorPalette.slice(0, moduleLabels.length) : ['#e2e8f0'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 12, font: { size: 11 } }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var label = context.label || '';
                                    var val = context.parsed || 0;
                                    var total = context.dataset.data.reduce(function(a, b) { return a + b; }, 0);
                                    var pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                    return ' ' + label + ': ' + val + ' (' + pct + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    /**
     * Update existing Chart instances with new data
     */
    function updateCharts(trendLabels, trendCounts, moduleLabels, moduleCounts) {
        var colorPalette = ['#6366f1', '#a855f7', '#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#ec4899', '#8b5cf6', '#14b8a6', '#64748b'];

        if (trendChart) {
            trendChart.data.labels = trendLabels.length ? trendLabels : ['No Data'];
            trendChart.data.datasets[0].data = trendCounts.length ? trendCounts : [0];
            trendChart.update();
        }

        if (moduleChart) {
            moduleChart.data.labels = moduleLabels.length ? moduleLabels : ['No Data'];
            moduleChart.data.datasets[0].data = moduleCounts.length ? moduleCounts : [1];
            moduleChart.data.datasets[0].backgroundColor = moduleLabels.length ? colorPalette.slice(0, moduleLabels.length) : ['#e2e8f0'];
            moduleChart.update();
        }
    }
</script>
@stop

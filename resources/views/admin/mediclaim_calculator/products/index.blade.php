@extends('admin.page')

@section('title', $title)

@section('extra_css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <style>
        div.dataTables_wrapper {
            width: 100%;
        }

        div.dataTables_wrapper div.dataTables_length,
        div.dataTables_wrapper div.dataTables_filter {
            margin-bottom: 12px;
        }

        div.dataTables_wrapper div.dataTables_length label,
        div.dataTables_wrapper div.dataTables_filter label {
            display: inline-flex !important;
            align-items: center;
            gap: 8px;
            margin-bottom: 0;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            white-space: nowrap;
        }

        div.dataTables_wrapper div.dataTables_filter {
            text-align: right;
        }

        div.dataTables_wrapper div.dataTables_filter input {
            display: inline-block !important;
            width: 240px !important;
            min-width: 180px;
            height: 36px !important;
            padding: 6px 12px !important;
            margin: 0 !important;
            font-size: 13.5px !important;
            line-height: 1.4 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            box-shadow: none !important;
            outline: none !important;
            background-color: #fff !important;
        }

        div.dataTables_wrapper div.dataTables_filter input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
        }

        div.dataTables_wrapper div.dataTables_length select {
            display: inline-block !important;
            width: auto !important;
            min-width: 72px;
            height: 36px !important;
            padding: 4px 28px 4px 10px !important;
            margin: 0 !important;
            font-size: 13.5px !important;
            line-height: 1.4 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            box-shadow: none !important;
        }

        div.dataTables_wrapper div.dataTables_info {
            padding-top: 10px;
            font-size: 13px;
            color: #64748b;
        }

        div.dataTables_wrapper div.dataTables_paginate ul.pagination {
            margin: 6px 0 0;
            justify-content: flex-end;
        }

        .dataTables_wrapper .dataTables_processing {
            background: rgba(255, 255, 255, 0.9) !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
            padding: 12px 18px !important;
            z-index: 10;
        }

        .drag-handle {
            cursor: grab;
            color: #94a3b8;
            font-size: 14px;
            padding: 2px 4px;
            transition: color 0.15s ease;
            user-select: none;
        }

        .drag-handle:hover {
            color: #4f46e5;
        }

        .drag-handle:active {
            cursor: grabbing;
        }

        .reorder-disabled .drag-handle {
            cursor: not-allowed !important;
            opacity: 0.3;
        }

        tr.sortable-ghost {
            opacity: 0.55;
            background-color: #eef2ff !important;
        }

        tr.sortable-chosen {
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.18);
        }

        .reorder-hint {
            font-size: 12.5px;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 7px 12px;
            margin-bottom: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .reorder-hint.is-disabled {
            color: #92400e;
            background: #fffbeb;
            border-color: #fde68a;
        }

        @media (max-width: 767.98px) {

            div.dataTables_wrapper div.dataTables_length,
            div.dataTables_wrapper div.dataTables_filter {
                text-align: left !important;
            }

            div.dataTables_wrapper div.dataTables_filter label {
                display: flex !important;
                width: 100%;
            }

            div.dataTables_wrapper div.dataTables_filter input {
                width: 100% !important;
                min-width: 0;
            }

            div.dataTables_wrapper div.dataTables_paginate ul.pagination {
                justify-content: center;
                margin-top: 10px;
            }
        }
    </style>
@stop

@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="my-3 d-flex align-items-center flex-wrap">
                <a href="{{ route('admin.mediclaim_calculator.products.create') }}" class="btn btn-primary mr-2 mb-1">
                    <span class="d-flex align-items-center">
                        <i class="ft-plus mr-1"></i>
                        <span>Create Product</span>
                    </span>
                </a>
                <a href="{{ route('admin.mediclaim_calculator.categories.index') }}" class="btn btn-secondary mr-2 mb-1">
                    <span class="d-flex align-items-center">
                        <i class="ft-folder mr-1"></i>
                        <span>Mediclaim Categories</span>
                    </span>
                </a>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-end mb-3">
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="mcp-filter-category" class="small text-muted mb-1">Category</label>
                            <select id="mcp-filter-category" class="form-control" style="font-size:14px;">
                                <option value="">All Categories</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}{{ $cat->is_active ? '' : ' (Hidden)' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <label for="mcp-filter-upcoming" class="small text-muted mb-1">Release</label>
                            <select id="mcp-filter-upcoming" class="form-control" style="font-size:14px;">
                                <option value="">All Release</option>
                                <option value="0">Live</option>
                                <option value="1">Upcoming</option>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <label for="mcp-filter-status" class="small text-muted mb-1">Visibility</label>
                            <select id="mcp-filter-status" class="form-control" style="font-size:14px;">
                                <option value="">All Visibility</option>
                                <option value="1">Visible</option>
                                <option value="0">Hidden</option>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <button type="button" id="mcp-reset-filters" class="btn btn-dark btn-sm">
                                <i class="ft-refresh-cw mr-1"></i> Reset
                            </button>
                        </div>
                    </div>

                    <table id="mcpProductsTable" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th width="70" class="text-center">Sr. No.</th>
                                <th>Category</th>
                                <th>Product Name</th>
                                <th>Product ID</th>
                                <th>URL</th>
                                <th width="145" class="text-center">Upcoming</th>
                                <th width="145" class="text-center">Show / Hide</th>
                                <th width="110" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_js')
    @parent
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

    <script>
        $(document).ready(function() {
            var reorderUrl = "{{ route('admin.mediclaim_calculator.products.reorder') }}";
            var sortableInstance = null;
            var isSavingOrder = false;

            var productsTable = $('#mcpProductsTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                order: [],
                ajax: {
                    url: "{{ route('admin.mediclaim_calculator.products.datatable') }}",
                    type: 'GET',
                    data: function(d) {
                        d.category_id = $('#mcp-filter-category').val();
                        d.is_upcoming = $('#mcp-filter-upcoming').val();
                        d.is_active = $('#mcp-filter-status').val();
                    }
                },
                columns: [{
                        data: 'sr_no',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle'
                    },
                    {
                        data: 'category_name',
                        name: 'category_name',
                        orderable: true,
                        className: 'align-middle'
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: true,
                        className: 'align-middle'
                    },
                    {
                        data: 'product_id',
                        name: 'product_id',
                        orderable: true,
                        className: 'align-middle'
                    },
                    {
                        data: 'url',
                        name: 'url',
                        orderable: true,
                        className: 'align-middle'
                    },
                    {
                        data: 'is_upcoming',
                        name: 'is_upcoming',
                        orderable: true,
                        searchable: false,
                        className: 'text-center align-middle stusBtn-td'
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        orderable: true,
                        searchable: false,
                        className: 'text-center align-middle stusBtn-td'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle'
                    }
                ],
                language: {
                    processing: '<div class="spinner-border text-primary spinner-border-sm mr-2" role="status"></div> Loading products...',
                    search: '_INPUT_',
                    searchPlaceholder: 'Search name, ID, URL...',
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ products',
                    infoEmpty: 'No products available',
                    infoFiltered: '(filtered from _MAX_ total)',
                    emptyTable: 'No Products Found',
                    zeroRecords: 'No matching products found.',
                    paginate: {
                        first: '«',
                        previous: '‹',
                        next: '›',
                        last: '»'
                    }
                }
            });

            function canReorderProducts() {
                var hasSearch = $.trim(productsTable.search()) !== '';
                var hasSort = productsTable.order().length > 0;
                var hasUpcomingFilter = $('#mcp-filter-upcoming').val() !== '';
                var hasStatusFilter = $('#mcp-filter-status').val() !== '';
                return !hasSearch && !hasSort && !hasUpcomingFilter && !hasStatusFilter;
            }

            function syncProductSortableState() {
                var enabled = canReorderProducts();
                var hint = $('#mcp-reorder-hint');
                var tableEl = $('#mcpProductsTable');
                var selectedCategory = $('#mcp-filter-category').val();

                if (enabled) {
                    tableEl.removeClass('reorder-disabled');
                    if (selectedCategory) {
                        hint.removeClass('is-disabled').html(
                            '<i class="ft-move"></i><span>Drag rows using the handle to reorder within the selected category. Changes save automatically.</span>'
                            );
                    } else {
                        hint.removeClass('is-disabled').html(
                            '<i class="ft-move"></i><span>Drag rows using the handle to reorder. Changes save automatically.</span>'
                            );
                    }
                } else {
                    tableEl.addClass('reorder-disabled');
                    hint.addClass('is-disabled').html(
                        '<i class="ft-info"></i><span>Clear search, sort, release, and visibility filters to enable drag &amp; drop reordering.</span>'
                        );
                }

                if (sortableInstance) {
                    sortableInstance.option('disabled', !enabled || isSavingOrder);
                }
            }

            function initProductSortable() {
                var tbody = document.querySelector('#mcpProductsTable tbody');
                if (!tbody || typeof Sortable === 'undefined') {
                    return;
                }

                if (sortableInstance) {
                    sortableInstance.destroy();
                }

                sortableInstance = Sortable.create(tbody, {
                    handle: '.drag-handle',
                    draggable: 'tr[data-id]',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    disabled: !canReorderProducts(),
                    onEnd: function(evt) {
                        if (evt.oldIndex === evt.newIndex) {
                            return;
                        }

                        var pageInfo = productsTable.page.info();
                        var orderedIds = [];
                        tbody.querySelectorAll('tr[data-id]').forEach(function(row, idx) {
                            var id = parseInt(row.getAttribute('data-id'), 10);
                            if (!isNaN(id)) {
                                orderedIds.push(id);
                            }
                            var srEl = row.querySelector('.sr-no-text');
                            if (srEl) {
                                srEl.textContent = pageInfo.start + idx + 1;
                            }
                        });

                        if (orderedIds.length === 0) {
                            return;
                        }

                        var payload = {
                            ordered_ids: orderedIds,
                            start: pageInfo.start
                        };
                        var selectedCategory = $('#mcp-filter-category').val();
                        if (selectedCategory) {
                            payload.category_id = parseInt(selectedCategory, 10);
                        }

                        isSavingOrder = true;
                        sortableInstance.option('disabled', true);

                        $.ajax({
                            url: reorderUrl,
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: payload,
                            dataType: 'json',
                            success: function(res) {
                                isSavingOrder = false;
                                syncProductSortableState();
                                if (res.code == 1) {
                                    if (typeof toastr !== 'undefined') {
                                        toastr.success(res.message ||
                                            'Order updated successfully.');
                                    }
                                } else {
                                    productsTable.ajax.reload(null, false);
                                    if (typeof errormsg === 'function') {
                                        errormsg(res.message || 'Failed to update order.',
                                            5000);
                                    }
                                }
                            },
                            error: function(xhr) {
                                isSavingOrder = false;
                                productsTable.ajax.reload(null, false);
                                var msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                                    xhr.responseJSON.message : 'Failed to update order.';
                                if (typeof errormsg === 'function') {
                                    errormsg(msg, 5000);
                                }
                            }
                        });
                    }
                });
            }

            productsTable.on('draw', function() {
                initProductSortable();
                syncProductSortableState();
            });

            $('#mcp-filter-category, #mcp-filter-upcoming, #mcp-filter-status').on('change', function() {
                productsTable.ajax.reload();
            });

            $('#mcp-reset-filters').on('click', function() {
                $('#mcp-filter-category').val('');
                $('#mcp-filter-upcoming').val('');
                $('#mcp-filter-status').val('');
                productsTable.search('').order([]).ajax.reload();
            });

            $(document).off('change', '.mcp-status-switch').on('change', '.mcp-status-switch', function() {
                var ele = $(this);
                var productId = ele.data('id');
                var badge = $('#mcp-status-badge-' + productId);
                var toggleUrl = "{{ route('admin.mediclaim_calculator.products.toggle_status') }}";

                ele.prop('disabled', true);
                $.ajax({
                    url: toggleUrl,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        id: productId
                    },
                    dataType: 'json',
                    success: function(res) {
                        ele.prop('disabled', false);
                        if (res.code == 1) {
                            if (res.is_active) {
                                badge.removeClass('badge-danger').addClass('badge-success')
                                    .text('Visible');
                                ele.prop('checked', true);
                            } else {
                                badge.removeClass('badge-success').addClass('badge-danger')
                                    .text('Hidden');
                                ele.prop('checked', false);
                            }
                            if (typeof toastr !== 'undefined') {
                                toastr.success(res.message);
                            }
                        } else {
                            ele.prop('checked', !ele.prop('checked'));
                            if (typeof errormsg === 'function') {
                                errormsg(res.message || 'Failed to update product visibility',
                                    5000);
                            }
                        }
                    },
                    error: function(xhr) {
                        ele.prop('disabled', false);
                        ele.prop('checked', !ele.prop('checked'));
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr
                            .responseJSON.message : 'Failed to update product visibility';
                        if (typeof errormsg === 'function') {
                            errormsg(msg, 5000);
                        }
                    }
                });
            });

            $(document).off('change', '.mcp-upcoming-switch').on('change', '.mcp-upcoming-switch', function() {
                var ele = $(this);
                var productId = ele.data('id');
                var badge = $('#mcp-upcoming-badge-' + productId);
                var toggleUrl = "{{ route('admin.mediclaim_calculator.products.toggle_upcoming') }}";

                ele.prop('disabled', true);
                $.ajax({
                    url: toggleUrl,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        id: productId
                    },
                    dataType: 'json',
                    success: function(res) {
                        ele.prop('disabled', false);
                        if (res.code == 1) {
                            if (res.is_upcoming) {
                                badge.removeClass('badge-secondary').addClass('badge-primary')
                                    .text('Upcoming');
                                ele.prop('checked', true);
                            } else {
                                badge.removeClass('badge-primary').addClass('badge-secondary')
                                    .text('Live');
                                ele.prop('checked', false);
                            }
                            if (typeof toastr !== 'undefined') {
                                toastr.success(res.message);
                            }
                        } else {
                            ele.prop('checked', !ele.prop('checked'));
                            if (typeof errormsg === 'function') {
                                errormsg(res.message || 'Failed to update upcoming status',
                                    5000);
                            }
                        }
                    },
                    error: function(xhr) {
                        ele.prop('disabled', false);
                        ele.prop('checked', !ele.prop('checked'));
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr
                            .responseJSON.message : 'Failed to update upcoming status';
                        if (typeof errormsg === 'function') {
                            errormsg(msg, 5000);
                        }
                    }
                });
            });
        });
    </script>
@stop

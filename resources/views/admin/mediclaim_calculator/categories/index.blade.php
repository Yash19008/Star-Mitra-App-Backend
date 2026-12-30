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
                <a href="{{ route('admin.mediclaim_calculator.categories.create') }}" class="btn btn-primary mr-2 mb-1">
                    <span class="d-flex align-items-center">
                        <i class="ft-plus mr-1"></i>
                        <span>Create Category</span>
                    </span>
                </a>
                <a href="{{ route('admin.mediclaim_calculator.products.index') }}" class="btn btn-secondary mr-2 mb-1">
                    <span class="d-flex align-items-center">
                        <i class="ft-box mr-1"></i>
                        <span>Mediclaim Products</span>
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
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="row align-items-end mb-3">
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="mcc-filter-status" class="small text-muted mb-1">Visibility</label>
                            <select id="mcc-filter-status" class="form-control" style="font-size:14px;">
                                <option value="">All Visibility</option>
                                <option value="1">Visible</option>
                                <option value="0">Hidden</option>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <button type="button" id="mcc-reset-filters" class="btn btn-dark btn-sm">
                                <i class="ft-refresh-cw mr-1"></i> Reset
                            </button>
                        </div>
                    </div>

                    <table id="mccCategoriesTable" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th width="70" class="text-center">Sr. No.</th>
                                <th>Category Name</th>
                                <th>URL</th>
                                <th width="110" class="text-center">Products</th>
                                <th width="160" class="text-center">Show / Hide</th>
                                <th width="120" class="text-center">Action</th>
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

<script>
$(document).ready(function() {
    var categoriesTable = $('#mccCategoriesTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [],
        ajax: {
            url: "{{ route('admin.mediclaim_calculator.categories.datatable') }}",
            type: 'GET',
            data: function(d) {
                d.is_active = $('#mcc-filter-status').val();
            }
        },
        columns: [
            { data: 'sr_no', orderable: false, searchable: false, className: 'text-center align-middle' },
            { data: 'name', name: 'name', orderable: true, className: 'align-middle' },
            { data: 'url', name: 'url', orderable: true, className: 'align-middle' },
            { data: 'products_count', name: 'products_count', orderable: true, searchable: false, className: 'text-center align-middle' },
            { data: 'is_active', name: 'is_active', orderable: true, searchable: false, className: 'text-center align-middle stusBtn-td' },
            { data: 'action', orderable: false, searchable: false, className: 'text-center align-middle' }
        ],
        language: {
            processing: '<div class="spinner-border text-primary spinner-border-sm mr-2" role="status"></div> Loading categories...',
            search: '_INPUT_',
            searchPlaceholder: 'Search name, URL...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ categories',
            infoEmpty: 'No categories available',
            infoFiltered: '(filtered from _MAX_ total)',
            emptyTable: 'No Categories Found',
            zeroRecords: 'No matching categories found.',
            paginate: {
                first: '«',
                previous: '‹',
                next: '›',
                last: '»'
            }
        }
    });

    $('#mcc-filter-status').on('change', function() {
        categoriesTable.ajax.reload();
    });

    $('#mcc-reset-filters').on('click', function() {
        $('#mcc-filter-status').val('');
        categoriesTable.search('').order([]).ajax.reload();
    });

    $(document).off('change', '.mcc-status-switch').on('change', '.mcc-status-switch', function() {
        var ele = $(this);
        var categoryId = ele.data('id');
        var badge = $('#mcc-status-badge-' + categoryId);
        var toggleUrl = "{{ route('admin.mediclaim_calculator.categories.toggle_status') }}";

        ele.prop('disabled', true);
        $.ajax({
            url: toggleUrl,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: { id: categoryId },
            dataType: 'json',
            success: function(res) {
                ele.prop('disabled', false);
                if (res.code == 1) {
                    if (res.is_active) {
                        badge.removeClass('badge-danger').addClass('badge-success').text('Visible');
                        ele.prop('checked', true);
                    } else {
                        badge.removeClass('badge-success').addClass('badge-danger').text('Hidden');
                        ele.prop('checked', false);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    }
                } else {
                    ele.prop('checked', !ele.prop('checked'));
                    if (typeof errormsg === 'function') {
                        errormsg(res.message || 'Failed to update category visibility', 5000);
                    }
                }
            },
            error: function(xhr) {
                ele.prop('disabled', false);
                ele.prop('checked', !ele.prop('checked'));
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to update category visibility';
                if (typeof errormsg === 'function') {
                    errormsg(msg, 5000);
                }
            }
        });
    });
});
</script>
@stop

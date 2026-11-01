@extends('admin.page')

@section('title', $title)
@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="my-3">
                <button class="btn btn-primary mr-2">
                    <span class="d-flex align-items-center">
                        <i class="ft-plus mr-1"></i>
                        <a href="{{ route('admin.plans.create') }}" class="buttons text-white"><span>Create Plan</span></a>
                    </span>
                </button>
                <button class="btn btn-secondary mr-2">
                    <span class="d-flex align-items-center">
                        <i class="ft-layers mr-1"></i>
                        <a href="{{ route('admin.plan_variants.index') }}" class="buttons text-white"><span>Plan Variants</span></a>
                    </span>
                </button>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="dataTables_filter custom-filter">
                                <form action="{{ route('admin.plans.index') }}" method="get">
                                    <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                        <input type="text" class="form-control input-crtl search-box col-sm-3"
                                            name="search" value="{{ $search }}" placeholder="Search by plan name..."
                                            style="font-size:14px;line-height:1.0;box-shadow:none;">
                                        <button class="btn btn-default"
                                            style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;"
                                            type="submit"><i class="fa fa-search"></i></button>
                                        @if ($search != '')
                                            <div class="ml-1" style="width:auto;">
                                                <a href="{{ route('admin.plans.index') }}"
                                                    class="btn btn-dark btn-md btn-block">ALL</a>
                                            </div>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-bordered table-responsive">
                                <thead>
                                    <tr>
                                        <th width="350">Plan Name</th>
                                        <th width="200" class="text-center">In Development</th>
                                        <th width="200" class="text-center">Status</th>
                                        <th width="150" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($results->total() == 0)
                                        <tr class="data">
                                            <td colspan="4" align="center">No Plans Found</td>
                                        </tr>
                                    @else
                                        @foreach ($results as $plan)
                                            <tr id="plan-row-{{ $plan->id }}">
                                                <td class="font-weight-bold">{{ $plan->name }}</td>
                                                <td class="text-center stusBtn-td">
                                                    <div class="custom-control custom-switch custom-control-inline mb-1 mb-xl-0" style="display:inline-flex; justify-content:center; align-items:center;">
                                                        <input type="checkbox" class="custom-control-input plan-indev-switch" id="indev-switch-{{ $plan->id }}" data-id="{{ $plan->id }}" {{ $plan->in_development ? 'checked' : '' }} style="cursor:pointer;">
                                                        <label class="custom-control-label mr-1" for="indev-switch-{{ $plan->id }}" style="cursor:pointer;">
                                                            <span class="badge {{ $plan->in_development ? 'badge-primary' : 'badge-secondary' }}" id="indev-badge-{{ $plan->id }}" style="font-size: 11px;">
                                                                {{ $plan->in_development ? 'In Dev' : 'Live' }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="text-center stusBtn-td">
                                                    <div class="custom-control custom-switch custom-control-inline mb-1 mb-xl-0" style="display:inline-flex; justify-content:center; align-items:center;">
                                                        <input type="checkbox" class="custom-control-input plan-status-switch" id="status-switch-{{ $plan->id }}" data-id="{{ $plan->id }}" {{ $plan->is_active ? 'checked' : '' }} style="cursor:pointer;">
                                                        <label class="custom-control-label mr-1" for="status-switch-{{ $plan->id }}" style="cursor:pointer;">
                                                            <span class="badge {{ $plan->is_active ? 'badge-success' : 'badge-danger' }}" id="status-badge-{{ $plan->id }}" style="font-size: 11px;">
                                                                {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('admin.plans.edit', $plan->id) }}" class=""
                                                        data-toggle="tooltip" title="Edit"><i
                                                             class="ft-edit-2 font-medium-3 mr-2"></i></a>
                                                    <form action="{{ route('admin.plans.destroy', $plan->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            style="background:none;border:none;color:#ff4961;cursor:pointer;"
                                                            onclick="return confirm('Are you sure you want to delete this plan? This will also delete its variants.')"
                                                            data-toggle="tooltip" title="Delete"><i
                                                                class="ft-trash-2 font-medium-3"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            {{ $results->links('vendor.pagination.custom') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_js')
@parent
<script>
$(document).ready(function() {
    $(document).off('change', '.plan-status-switch').on('change', '.plan-status-switch', function() {
        var ele = $(this);
        var planId = ele.data('id') || ele.closest('tr').attr('id').replace('plan-row-', '');
        var badge = $('#status-badge-' + planId);
        var toggleUrl = "{{ route('admin.plans.toggle_status') }}";

        ele.prop('disabled', true);
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
            url: toggleUrl,
            type: 'POST',
            data: { id: planId },
            dataType: 'json',
            success: function(res) {
                ele.prop('disabled', false);
                if (res.code == 1) {
                    if (res.is_active) {
                        badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                        ele.prop('checked', true);
                    } else {
                        badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                        ele.prop('checked', false);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    }
                } else {
                    ele.prop('checked', !ele.prop('checked'));
                    if (typeof errormsg === 'function') {
                        errormsg(res.message || 'Failed to update plan status', 5000);
                    }
                }
            },
            error: function() {
                ele.prop('disabled', false);
                ele.prop('checked', !ele.prop('checked'));
                if (typeof errormsg === 'function') {
                    errormsg('Failed to update plan status', 5000);
                }
            }
        });
    });

    $(document).off('change', '.plan-indev-switch').on('change', '.plan-indev-switch', function() {
        var ele = $(this);
        var planId = ele.data('id') || ele.closest('tr').attr('id').replace('plan-row-', '');
        var badge = $('#indev-badge-' + planId);
        var toggleUrl = "{{ route('admin.plans.toggle_development') }}";

        ele.prop('disabled', true);
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
            url: toggleUrl,
            type: 'POST',
            data: { id: planId },
            dataType: 'json',
            success: function(res) {
                ele.prop('disabled', false);
                if (res.code == 1) {
                    if (res.in_development) {
                        badge.removeClass('badge-secondary').addClass('badge-primary').text('In Dev');
                        ele.prop('checked', true);
                    } else {
                        badge.removeClass('badge-primary').addClass('badge-secondary').text('Live');
                        ele.prop('checked', false);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    }
                } else {
                    ele.prop('checked', !ele.prop('checked'));
                    if (typeof errormsg === 'function') {
                        errormsg(res.message || 'Failed to update plan development status', 5000);
                    }
                }
            },
            error: function() {
                ele.prop('disabled', false);
                ele.prop('checked', !ele.prop('checked'));
                if (typeof errormsg === 'function') {
                    errormsg('Failed to update plan development status', 5000);
                }
            }
        });
    });
});
</script>
@stop
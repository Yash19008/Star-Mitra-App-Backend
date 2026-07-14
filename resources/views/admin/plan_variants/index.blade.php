@extends('admin.page')

@section('title', $title)
@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="my-3">
                <button class="btn btn-primary mr-2">
                    <span class="d-flex align-items-center">
                        <i class="ft-plus mr-1"></i>
                        <a href="{{ route('admin.plan_variants.create') }}" class="buttons"
                            style="color:white;"><span>Create</span></a>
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
                                <form action="{{ route('admin.plan_variants.index') }}" method="get">
                                    <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                        <input type="text" class="form-control input-crtl search-box col-sm-3"
                                            name="search" value="{{ $search }}" placeholder="Search by variant name"
                                            style="font-size:14px;line-height:1.0;box-shadow:none;">
                                        <button class="btn btn-default"
                                            style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;"
                                            type="submit"><i class="fa fa-search"></i></button>
                                        @if ($search != '')
                                            <div class="ml-1" style="width:auto;">
                                                <a href="{{ route('admin.plan_variants.index') }}"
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
                                        <th width="500">Plan Name</th>
                                        <th width="500">Variant Name</th>
                                        <th width="500" class="text-center">Status</th>
                                        <th width="500" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($results->total() == 0)
                                        <tr class="data">
                                            <td colspan="4" align="center">No Records Found</td>
                                        </tr>
                                    @else
                                        @foreach ($results as $variant)
                                            <tr>
                                                <td>{{ $variant->plan ? $variant->plan->name : 'N/A' }}</td>
                                                <td>{{ $variant->name }}</td>
                                                <td class="text-center">
                                                    @if ($variant->is_active)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('admin.plan_variants.edit', $variant->id) }}"
                                                        class="" data-toggle="tooltip" title="Edit"><i
                                                            class="ft-edit-2 font-medium-3 mr-2"></i></a>
                                                    <form action="{{ route('admin.plan_variants.destroy', $variant->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            style="background:none;border:none;color:#ff4961;cursor:pointer;"
                                                            onclick="return confirm('Are you sure you want to delete this variant?')"
                                                            data-toggle="tooltip" title="Delete"><i
                                                                class="ft-trash-2 font-medium-3"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

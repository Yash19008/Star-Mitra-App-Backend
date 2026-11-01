@extends('admin.page')

@section('title', $title)
@section('content_header')
<div class="row">
    <div class="col-12">
        <div class="my-3">
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-plus mr-1"></i>
                    <a href="{{ route('other_calculators_admin.add') }}" class="buttons text-white"><span>Create</span></a>
                </span>
            </button>
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-folder mr-1"></i>
                    <a href="{{ route('other_calculators_cat_admin') }}" class="buttons text-white"><span>Other Calculators Categories</span></a>
                </span>
            </button>
            <button class="btn btn-info mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-tag mr-1"></i>
                    <a href="{{ route('content_types_admin') }}" class="buttons text-white"><span>Content Types</span></a>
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
                            <form action="{{ url('admin/other-calculators') }}" method="get">
                                <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                    <input type="text" class="form-control input-crtl search-box col-sm-3" name="search" value="{{ @$search }}" placeholder="Search by category" style="font-size:14px;line-height:1.0;box-shadow:none;">
                                    <button class="btn btn-default" style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;" type="submit"><i class="fa fa-search"></i></button>
                                    @if(@$search != '')
                                    <div class="ml-1" style="width:auto;">
                                        <a href="{{ url('admin/other-calculators') }}" class="btn btn-dark btn-md btn-block">ALL</a>
                                    </div>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <table id="example1" class="table table-bordered table-responsive">
                            <thead>
                                <tr>
                                    <th width="180">Category</th>
                                    <th width="140">Content Type</th>
                                    <th width="200">Remark</th>
                                    <th width="250">Link</th>
                                    <th width="90">Is New</th>
                                    <th width="130" class="text-center"><a>Status<i class="ml-1"></i></a></th>
                                    <th width="130" class="text-center"><a>Action<i class="ml-1"></i></a></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($results->total() == 0)
                                    <tr class="data">
                                        <td colspan="7" align="center">No Records Found</td>
                                    </tr>
                                @else
                                    @foreach($results as $key => $row)
                                        <tr class="data module-list" id="data-{{ $row->id }}">
                                            <td class="img-td font-weight-bold">{{ @$row->other_category->category_name }}</td>
                                            <td>
                                                @if(@$row->content_type)
                                                    <span class="badge badge-info">{{ $row->content_type->name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="img-td">{{ @$row->remarks ?: '-' }}</td>
                                            <td class="img-td">
                                                @if($row->link)
                                                    <a href="{{ $row->link }}" target="_blank" rel="noopener noreferrer">{{ $row->link }}</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ @$row->is_new == "true" ? "Yes" : "No" }}</td>
                                            <td class="text-center stusBtn-td">
                                                <div class="custom-switch custom-control-inline mb-1 mb-xl-0" style="display:flex; justify-content:center;">
                                                    <input type="checkbox" class="custom-control-input switch" id="custom-switch-{{ $key }}" {{ $row->is_active == 'yes' ? 'checked' : '' }}>
                                                    <label class="custom-control-label mr-1" for="custom-switch-{{ $key }}"></label>
                                                </div>
                                            </td>
                                            <td class="text-center list-action actBtn-td">
                                                <a href="{{ url('admin/other-calculators/edit/' . $row->id) }}" data-toggle="tooltip" title="Edit"><i class="ft-edit-2 font-medium-3 mr-2"></i></a>
                                                <a href="javascript:;" class="delete" data-toggle="tooltip" data-module="{{ @$main_module }}" title="Delete"><i class="ft-trash-2 font-medium-3 mr-2 text-danger"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                {{ $results->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="hdn" value="{{ $tbl }}">
@stop

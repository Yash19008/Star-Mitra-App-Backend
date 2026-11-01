@extends('admin.page')

@section('title',$title)
@section('content_header')
<div class="row">
    <div class="col-12">
        <div class="my-3">
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-plus mr-1"></i>
                    <a href="{{route('marketing_admin.add')}}" class="buttons"><span>Create</span></a>
                </span>
            </button>
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">

                    <a href="{{route('marketing_cat_admin')}}" class="buttons"><span>Marketing Categories</span></a>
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
                            <table id="example1" class="table table-bordered table-responsive">
                                <thead>
                                <tr>
                                    <th width="250">Poster</th>
                                    <th width="250">Category</th>
                                    <th width="250">Remarks</th>
                                    <th width="100">Is New</th>
                                    <th width="140" class="text-center"><a>Free / Paid<i class="ml-1"></i></a></th>
                                    <th width="120" class="text-center"><a>Status<i class="ml-1"></i></a></th>
                                    <th width="120" class="text-center"><a>Action<i class="ml-1"></i></a></th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($results->total()==0)
                                    <tr class="data">
                                        <td colspan="11" align="center">No Records Found</td>
                                    </tr>
                                @else
                                    @php
                                        $i = $results->firstItem() - 1;
                                    @endphp
                                    @foreach($results as $key=>$row)
                                        <tr class="data module-list" id="data-{{ $row->id }}">
                                            <td class="img-td">
                                                <div class="">
                                                    <img style="text-align:center;width:125px;height:80px;object-fit:contain;" src="{{ $row->poster ?  asset('storage/uploads/marketing/'.@$row->poster) : asset('images/default.png') }}" class="list-image-prof">
                                                </div>
                                            </td>
                                            <td class="img-td">
                                                @if(@$row->marketing_category->parent)
                                                    <span class="text-muted small d-block"><i class="ft-folder mr-1"></i>{{ $row->marketing_category->parent->category_name }}</span>
                                                    <span class="font-weight-bold text-dark"><i class="ft-corner-down-right mr-1 text-primary"></i>{{ $row->marketing_category->category_name }}</span>
                                                @elseif(@$row->marketing_category)
                                                    <span class="font-weight-bold text-dark"><i class="ft-folder mr-1 text-primary"></i>{{ $row->marketing_category->category_name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="img-td">{{@$row->remarks ? @$row->remarks : '-'}}</td>
                                            <td>{{ @$row->is_new == "true" ? "Yes" : "No" }}</td>
                                            <td class="text-center stusBtn-td">
                                                <div class="custom-switch custom-control-inline mb-1 mb-xl-0" style="display:flex; justify-content:center; align-items:center;">
                                                    <input type="checkbox" class="custom-control-input paid-switch" id="paid-switch-{{$row->id}}" {{$row->is_paid == 'paid' ? 'checked' : ''}}>
                                                    <label class="custom-control-label mr-1" for="paid-switch-{{$row->id}}">
                                                        <span class="badge {{ $row->is_paid == 'paid' ? 'badge-warning' : 'badge-success' }} paid-badge" id="paid-badge-{{$row->id}}" style="font-size: 11px;">
                                                            {{ ucfirst($row->is_paid ?? 'free') }}
                                                        </span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td class="text-center stusBtn-td">
                                                <div class="custom-switch custom-control-inline mb-1 mb-xl-0" style="display:flex;">
                                                    <input type="checkbox" class="custom-control-input switch" id="custom-switch-{{$key}}" {{$row->is_active == 'yes' ? 'checked' : ''}}>
                                                    <label class="custom-control-label mr-1" for="custom-switch-{{$key}}">
                                                    </label>
                                                </div>
                                            </td>
                                            <td class="text-center list-action actBtn-td">
                                                <a href="{{ url('admin/marketing-posters/edit/'.$row->id) }}" class="" data-toggle="tooltip" title="Edit"><i class="ft-edit-2 font-medium-3 mr-2"></i></a>
                                                <a href="javascript:;" class="delete" data-toggle="tooltip" data-module="{{@$main_module}}"  title="Delete"><i class="ft-trash-2 font-medium-3 mr-2"></i></a>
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
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </div>
    <input type="hidden" id="hdn" value="{{$tbl}}">
@stop

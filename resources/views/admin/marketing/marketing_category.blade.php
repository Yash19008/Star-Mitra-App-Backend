@extends('admin.page')

@section('title',$title)
@section('content_header')
<div class="row">
    <div class="col-12">
        <div class="my-3">
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-plus mr-1"></i>
                    <a href="{{route('marketing_cat_admin.add')}}" class="buttons"><span>Create</span></a>
                </span>
            </button>
            <button class="btn btn-secondary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-arrow-left mr-1"></i>
                    <a href="{{ route('marketing_admin') }}" data-toggle="tooltip" title="Back" class="buttons a_back text-white">Back to Marketing</a>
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
                            <div id="" class="dataTables_filter custom-filter">
                                <form action="{{url('admin/marketing-cat')}}" method="get">
                                <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                        <input type="text" class="form-control input-crtl search-box col-sm-3" name="search" value="{{@$search}}" placeholder="Search by category" style="font-size:14px;line-height:1.0;box-shadow:none;">
                                        <button class="btn btn-default" style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;" type="submit"><i class="fa fa-search"></i></button>
                                        @if(@$search!='')
                                        <div class="ml-1" style="width:auto;">
                                            <a href="{{url('admin/marketing-cat')}}" class="btn btn-dark btn-md btn-block">ALL</a>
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
                                    <th width="120">Thumbnail</th>
                                    <th width="300">Category Name</th>
                                    <th width="220">Parent Category</th>
                                    <th width="150" class="text-center"><a>Status<i class="ml-1"></i></a></th>
                                    <th width="150" class="text-center"><a>Action<i class="ml-1"></i></a></th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($results->total()==0)
                                    <tr class="data">
                                        <td colspan="5" align="center">No Records Found</td>
                                    </tr>
                                @else
                                    @php
                                        $i = $results->firstItem() - 1;
                                    @endphp
                                    @foreach($results as $key=>$row)
                                        <tr class="data module-list" id="data-{{ $row->id }}">
                                            <td class="img-td">
                                                <div class="">
                                                    <img style="text-align:center;width:80px;height:60px;object-fit:contain;" src="{{ $row->thumbnail_image ?  asset('storage/uploads/marketing/'.@$row->thumbnail_image) : asset('images/default.png') }}" class="list-image-prof">
                                                </div>
                                            </td>
                                            <td class="img-td font-weight-bold">{{@$row->category_name ? @$row->category_name : '-'}}</td>
                                            <td>
                                                @if(@$row->parent)
                                                    <span class="badge badge-info">{{ $row->parent->category_name }}</span>
                                                @else
                                                    <span class="badge badge-secondary">Root Category</span>
                                                @endif
                                            </td>
                                            <td class="text-center stusBtn-td">                                                
                                                <div class="custom-switch custom-control-inline mb-1 mb-xl-0" style="display:flex; justify-content:center;">
                                                    <input type="checkbox" class="custom-control-input switch" id="custom-switch-{{$key}}" {{$row->is_active == 'yes' ? 'checked' : ''}}>
                                                    <label class="custom-control-label mr-1" for="custom-switch-{{$key}}">
                                                    </label>
                                                </div>
                                            </td>
                                            <td class="text-center list-action actBtn-td">
                                                <a href="{{ url('admin/marketing-cat/edit/'.$row->id) }}" class="" data-toggle="tooltip" title="Edit"><i class="ft-edit-2 font-medium-3 mr-2"></i></a>
                                                <a href="javascript:;" class="delete" data-toggle="tooltip" data-module="{{@$main_module}}"  title="Delete"><i class="ft-trash-2 font-medium-3 mr-2 text-danger"></i></a>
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

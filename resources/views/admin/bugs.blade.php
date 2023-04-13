@extends('admin.page')

@section('title',$title)

@section('content')

<div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div id="" class="dataTables_filter custom-filter">
                                <form action="{{url('admin/bugs-reports')}}" method="get">
                                <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                        <input type="text" class="form-control input-crtl search-box col-sm-3" name="search" value="{{@$search}}" placeholder="Search by user" style="font-size:14px;line-height:1.0;box-shadow:none;">
                                        <button class="btn btn-default" style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;" type="submit"><i class="fa fa-search"></i></button>
                                        @if(@$search!='')
                                        <div class="ml-1" style="width:auto;">
                                            <a href="{{url('admin/bugs-reports')}}" class="btn btn-dark btn-md btn-block">ALL</a>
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
                                    <th width="200">User Name</th>
                                    <th width="200">Timestamp</th>
                                    <th width="200">Remarks</th>
                                    <th width="200">Attachment</th>
                                    <!-- <th width="200" class="text-center"><a>Status<i class="ml-1"></i></a></th> -->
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
                                            <td class="img-td">{{@$row->user->full_name}}</td>
                                            <td class="img-td">{{@$row->timestamp ? @$row->timestamp : '-'}}</td>
                                            <td class="img-td">{{@$row->remarks ? @$row->remarks : '-'}}</td>
                                            <td class="img-td">
                                                @if($row->attachment)
                                                    <a href="{{asset('storage/uploads/bugs/'.$row->attachment.'')}}" target="_blank">Click here</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <!-- <td class="text-center stusBtn-td">                                                
                                                <div class="custom-switch custom-control-inline mb-1 mb-xl-0" style="display:flex;">
                                                    <input type="checkbox" class="custom-control-input switch" id="custom-switch-{{$key}}" {{$row->is_active == 'yes' ? 'checked' : ''}}>
                                                    <label class="custom-control-label mr-1" for="custom-switch-{{$key}}">
                                                    </label>
                                                </div>
                                            </td> -->
                                           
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

@extends('admin.page')

@section('title',$title)
@section('content_header')
<div class="row">
    <div class="col-12">
        <div class="my-3">
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <a id="export-data" href="javascript:;" class="buttons"><span>Export Data</span></a>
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
                                <form action="{{url('admin/users')}}" id="users_form" method="get">
                                <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                        <input type="text" class="form-control input-crtl search-box col-sm-3" name="search" value="{{@$search}}" placeholder="Search by name" style="font-size:14px;line-height:1.0;box-shadow:none;">
                                        <button class="btn btn-default search-button" style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;" type="submit"><i class="fa fa-search"></i></button>
                                        @if(@$search!='')
                                        <div class="ml-1" style="width:auto;">
                                            <a href="{{url('admin/users')}}" class="btn btn-dark btn-md btn-block">ALL</a>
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
                                    <th width="10%" class=""></th>
                                    <th width="20%">Full Name</th>
                                    <th width="15%">Email</th>
                                    <th width="15%">Mobile</th>
                                    <th width="15%">Date of Birth</th>
                                    <th width="10%">Gender</th>
                                    <th width="10%">App Version</th>
                                    <th width="10%">Last Login</th>
                                    <th width="10%" class="text-center"><a>Status<i class="ml-1"></i></a></th>
                                    <th width="15%"class="text-center"><a>Action<i class="ml-1"></i></a></th>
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
                                            <td class="no-sort ">
                                                <div class="bg-image">
                                                    <img style="width:40px;height:40px;object-fit:contain;" src="{{ $row->photo ?  asset('/storage/uploads/users/'.@$row->photo) : asset('images/default.png') }}" class="list-image-prof">
                                                </div>
                                            </td>
                                            <td class="img-td">{{@$row->full_name}}</td>
                                            <td class="img-td">{{@$row->email_id ? @$row->email_id : '-'}}</td>
                                            <td class="img-td">{{@$row->mobile_number ? @$row->mobile_number : '-'}}</td>
                                            <td class="img-td">{{@$row->date_of_birth ? @$row->date_of_birth : '-'}}</td>

                                            <td class="img-td">{{@$row->gender ? @$row->gender : '-'}}</td>
                                            <td class="img-td">{{@$row->app_version ? @$row->app_version : '-'}}</td>
                                            <td class="img-td">{{@$row->last_login ? @$row->last_login : '-'}}</td>
                                            <td class="text-center stusBtn-td">
                                                <div class="custom-switch custom-control-inline mb-1 mb-xl-0" style="display:flex;">
                                                    <input type="checkbox" class="custom-control-input switch" id="custom-switch-{{$key}}" {{$row->is_active == 'yes' ? 'checked' : ''}}>
                                                    <label class="custom-control-label mr-1" for="custom-switch-{{$key}}">
                                                    </label>
                                                </div>
                                            </td>
                                            <td class="text-center list-action actBtn-td">
                                                <a href="{{ url('admin/users/information/'.$row->id) }}" class="" data-toggle="tooltip" title="View"><i class="ft-eye font-medium-3 mr-2"></i></a>
                                                <!-- <a href="{{ url('admin/users/edit/'.$row->id) }}" class="" data-toggle="tooltip" title="Edit"><i class="ft-edit-2 font-medium-3 mr-2"></i></a> -->
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($results->total()>0)
                    <div class="row">
                        <div class="col-sm-5">
                            <div  class="pagination-txt">Showing <span>{{$results->firstItem()}} - {{$results->lastItem()}} </span> of <span>{{$results->total()}}</span> entries</div>
                        </div>
                        {{ $results->links('vendor.pagination.custom') }}
                    </div>
                    @endif
                </div>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </div>
    <input type="hidden" id="hdn" value="{{$tbl}}">
@stop

@section('extra_js')
<script>
    $(document).ready(function() {
        $(document).on('click', '#export-data', function (e) {
            e.preventDefault();
            var data =  $( "#users_form" ).serialize();
            $('#users_form').attr('action', siteUrl+'/export-users?'+data);
            $('#users_form').submit();

        });
        $(document).on('click', '.search-button', function (e) {
            e.preventDefault();

            $('#users_form').attr('action', siteUrl+'/users');
            $('#users_form').submit();
        })


    });
</script>
@stop



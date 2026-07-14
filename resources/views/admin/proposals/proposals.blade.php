@extends('admin.page')

@section('title',$title)
@section('content_header')
<!-- <div class="row">
    <div class="col-12">
        <div class="my-3">
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-plus mr-1"></i>
                    <a href="{{route('proposal_admin.add')}}" class="buttons"><span>Create</span></a>
                </span>
            </button>
        </div>
    </div>
</div> -->
@stop

@section('content')

<div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div id="" class="dataTables_filter custom-filter">
                                <form action="{{url('admin/proposal_admin')}}" method="get">
                                <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                        <input type="text" class="form-control input-crtl search-box col-sm-3" name="search" value="{{@$search}}" placeholder="Search by client name" style="font-size:14px;line-height:1.0;box-shadow:none;">
                                        <button class="btn btn-default" style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;" type="submit"><i class="fa fa-search"></i></button>
                                        @if(@$search!='')
                                        <div class="ml-1" style="width:auto;">
                                            <a href="{{url('admin/proposal_admin')}}" class="btn btn-dark btn-md btn-block">ALL</a>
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
                                    <th width="200">Client Name</th>
                                    <th width="200">Mobile</th>
                                    <th width="200">Date</th>
                                    <th width="200">Time</th>
                                    <th width="200">Plan Name</th>
                                    <th width="200">Plan Year</th>
                                    <th width="200">Proposal Status</th>
                                    <!-- <th width="25%"class="text-center"><a>Action<i class="ml-1"></i></a></th> -->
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
                                            <td class="img-td">{{@$row->client_name}}</td>
                                            <td class="img-td">{{@$row->mobile ? @$row->mobile : '-'}}</td>
                                            <td class="img-td">{{@$row->date ? date('d-m-Y', strtotime(@$row->date)) : '-'}}</td>
                                            <td class="img-td">{{@$row->time ? @$row->time : '-'}}</td>
                                            <td class="img-td">{{@$row->plan_name ? @$row->plan_name : '-'}}</td>
                                            <td class="img-td">{{@$row->plan_year ? @$row->plan_year : '-'}}</td>
                                            <td class="text-center">
                                                @if(@$row->proposal_status_id)
                                                    @if(strtoupper(@$row->proposalStatus->status) == 'PROPOSAL SENT')
                                                        <span class="badge badge-info">{{ @$row->proposalStatus->status }}</span>
                                                    @elseif(strtoupper(@$row->proposalStatus->status) == 'CONVERTED')
                                                        <span class="badge badge-success">{{ @$row->proposalStatus->status }}</span>
                                                    @elseif(strtoupper(@$row->proposalStatus->status) == 'REJECTED BY CO.')
                                                        <span class="badge badge-danger">{{ @$row->proposalStatus->status }}</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ @$row->proposalStatus->status }}</span>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <!-- <td class="text-center list-action actBtn-td">
                                                <a href="{{ url('admin/proposals/information/'.$row->id) }}" class="" data-toggle="tooltip" title="View"><i class="ft-eye font-medium-3 mr-2"></i></a>
                                                <a href="{{ url('admin/proposals/edit/'.$row->id) }}" class="" data-toggle="tooltip" title="Edit"><i class="ft-edit-2 font-medium-3 mr-2"></i></a>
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

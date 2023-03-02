@extends('admin.page')

@section('title', $title)

@section('content_header')
@stop
@section('content')
<div class="row">
        <div class="col-12">
            <div class="content-header">{{@$title}}</div>
        </div>
    </div>
    @include('admin.include.notification')

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12 table-responsive">
            <div class="card card-primary">
                <form class="form-horizontal" id="{{$frn_id}}" novalidate action="{{$action}}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="card-body">
                        <!-- ./form sub header-->
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Client Name<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="client_name"  class="form-control"  value="{{ old('client_name',@$proposal->client_name) }}" placeholder="Client Name" required>

                            </div>
                        </div>
                    
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Mobile<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="mobile"  class="form-control"  value="{{ old('mobile',@$proposal->mobile) }}" placeholder="Mobile Number" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Date<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='date' name="date"  class="form-control"  value="{{ old('date',@$proposal->date) }}" placeholder="Date" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Time<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='time' name="time"  class="form-control"  value="{{ old('time',@$proposal->time) }}" placeholder="Time" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Plan Name<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="plan_name"  class="form-control"  value="{{ old('plan_name',@$proposal->plan_name) }}" placeholder="Plan Name" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Plan Year<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="plan_year"  class="form-control"  value="{{ old('plan_year',@$proposal->plan_year) }}" placeholder="Plan Year" required>

                            </div>
                        </div>
                       
                        <div class="form-group row">
                            <div class="offset-2 col-sm-10">
                                <button type="submit" class="btn btn-dark ">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
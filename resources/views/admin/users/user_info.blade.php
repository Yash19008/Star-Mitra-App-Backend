@extends('admin.page')

@section('title',$title)

@section('content_header')
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" style="margin-top:10px">
        
    </div>
</div>
@stop
@section('content')
<div class="row">
    <!-- About Me Box Start-->
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-body">
                <div class="row">
                    <h3 style="margin-bottom:30px">Basic User Information</h3>
                        <div class="col-md-4">
                            <center>
                                <img width="200px" height="200px" class="profile-user-img img-responsive img-circle" src="{{@$user->avatar ? asset('/storage/user/avatar/'.@$user->avatar) : asset('images/default.png')}}">
                            </center>
                        </div>
                     
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>User Name</strong>
                                    <p class="text-muted">{{@$user ? @$user->name : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>User Type</strong>
                                    <p class="text-muted">{{@$user->user_type ? @$user->user_type->name : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Email</strong>
                                    <p class="text-muted">{{@$user->email ? @$user->email : '-'}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Mobile</strong>
                                    <p class="text-muted">{{@$user->mobile ? @$user->mobile : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Is Mobile Verified</strong>
                                    <p class="text-muted">
                                    {{@$user->is_mobil_verified ? @$user->is_mobil_verified : 0}}
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Address</strong>
                                    <p class="text-muted">{{@$user->address ? @$user->address : '-'}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Plan</strong>
                                    <p class="text-muted">{{@$user->plan ? @$user->plan->name : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Priority</strong>
                                    <p class="text-muted">{{@$user->coupon_amount ? @$user->coupon_amount : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Created At</strong>
                                    <p class="text-muted">{{@$user->created_at ? (@$user->created_at) : '-'}}</p>
                                </div>
                            </div>
                        </div>
                      
                    </div>
                
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="card-body">            
                <div class="row">                                
                    <div class="col-sm-12">
                    <h3>User Vehicles</h3>
                    <table class="table table-bordered table-striped table-responsive">
                        <thead>
                            <tr>
                                <th width="300">Brand</th>
                                <th width="300">Model</th>
                                <th width="300">Variant</th>
                                <th width="300">Year</th>
                                <th width="300">Type</th>
                            </tr>
                        </thead>       
                        <tbody>
                        @if(count($user_vehicle) == 0)
                        <tr class="data">
                            <td colspan="5" align="center">No Records Found</td>
                        </tr>
                        @else
                        @foreach ($user_vehicle as $user_v)
                        <tr>
                            <td>{{@$user_v->brand->name }}</td>
                            <td>{{@$user_v->model->name}}</td>
                            <td>{{@$user_v->variant->name}}</td>
                            <td>{{@$user_v->year}}</td>
                            <td>{{@$user_v->type}}</td>
                        </tr>
                        @endforeach
                        @endif
                        </tbody>
                    </table>
                  
                </div>
            </div>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
@stop
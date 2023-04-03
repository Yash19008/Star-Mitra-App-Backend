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
                                <img width="150px" height="150px" class="profile-user-img img-responsive img-circle" src="{{@$user->photo ? asset('/storage/uploads/users/'.@$user->photo) : asset('images/default.png')}}">
                            </center>
                        </div>
                        
                     
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Full Name</strong>
                                    <p class="text-muted">{{@$user->full_name ? @$user->full_name : '-'}}</p>
                                </div>
                            
                                <div class="col-md-4">
                                    <strong>Email</strong>
                                    <p class="text-muted">{{@$user->email_id ? @$user->email_id : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Mobile</strong>
                                    <p class="text-muted">{{@$user->mobile_number ? @$user->mobile_number : '-'}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Date Of Birth</strong>
                                    <p class="text-muted">{{@$user->date_of_birth ? @$user->date_of_birth : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Address</strong>
                                    <p class="text-muted">
                                    {{@$user->address ? @$user->address : '-'}}
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <strong>User Level</strong>
                                    <p class="text-muted">{{@$user->user_level ? @$user->user_level : '-'}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Bio</strong>
                                    <p class="text-muted">{{@$user->bio ? @$user->bio : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Achievements</strong>
                                    <p class="text-muted">{{@$user->achievements ? @$user->achievements : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Company Name</strong>
                                    <p class="text-muted">{{@$user->company_name ? (@$user->company_name) : '-'}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Gender</strong>
                                    <p class="text-muted">{{@$user->gender ? (@$user->gender) : '-'}}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Company Logo</strong>
                                    @if(@$user->company_logo)
                                    <img width="100px" height="100px" class="profile-user-img img-responsive img-circle" src="{{@$user->company_logo ? asset('/storage/uploads/users/'.@$user->company_logo) : asset('images/default.png')}}">
                                    @else
                                    '-'
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <strong>Short Description</strong>
                                    <p class="text-muted">{{@$user->short_description ? (@$user->short_description) : '-'}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Twitter</strong>
                                    <p class="text-muted"><a href="{{@$user->twitter}}">{{@$user->twitter ? (@$user->twitter) : '-'}}</a></p>
                                </div>
                                <div class="col-md-4">
                                    <strong>LinkedIn</strong>
                                    <p class="text-muted"><a href="{{@$user->linkedin}}">{{@$user->linkedin ? (@$user->linkedin) : '-'}}</a></p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Instagram</strong>
                                    <p class="text-muted"><a href="{{@$user->instagram}}">{{@$user->instagram ? (@$user->instagram) : '-'}}</a></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Facbook</strong>
                                    <p class="text-muted"><a href="{{@$user->facebook}}">{{@$user->facebook ? (@$user->facebook) : '-'}}</a></p>
                                </div>
                                <div class="col-md-4">
                                    <strong>whatsapp</strong>
                                    <p class="text-muted"><a href="{{@$user->whatsapp}}">{{@$user->whatsapp ? (@$user->whatsapp) : '-'}}</a></p>
                                </div>
                              
                            </div>
                        </div>
                      
                    </div>
                
            </div>
        </div>
    </div>
</div>
@stop
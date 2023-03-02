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
                            <label for="inputName" class="col-sm-2 control-label">Full Name<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="full_name"  class="form-control"  value="{{ old('full_name',@$user->full_name) }}" placeholder="Full Name" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Email Id<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='email' name="email_id"  class="form-control"  value="{{ old('email_id',@$user->email_id) }}" placeholder="Email Id" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Mobile Number<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="mobile_number"  class="form-control"  value="{{ old('mobile_number',@$user->mobile_number) }}" placeholder="Mobile Number" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Date OF Birth<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='date' name="date_of_birth"  class="form-control"  value="{{ old('date_of_birth',@$user->date_of_birth) }}" placeholder="Date of Birth" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">User Level<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="user_level"  class="form-control"  value="{{ old('user_level',@$user->user_level) }}" placeholder="User Level" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Gender<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <fieldset>
                                <div class="some-class">
                                    <input type="radio" class="radio" name="gender" value="male" id="male" {{@$user->gender == 'male' ? 'checked' : ''}}/>
                                    <label for="male">Male</label>
                                    <input type="radio" class="radio" name="gender" value="female" id="female" {{@$user->gender == 'female' ? 'checked' : ''}}/>
                                    <label for="female">Female</label>
                                    <input type="radio" class="radio" name="gender" value="other" id="other" {{@$user->gender == 'other' ? 'checked' : ''}}/>
                                    <label for="other">Other</label>
                                </div>
                                </fieldset>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Address <i class="text-danger">*</i></label>
                            <div class="col-sm-5">
								<textarea class="form-control" name="address" id="address" required>{{ old('address',@$user->address) }}</textarea>
							</div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Bio <i class="text-danger">*</i></label>
                            <div class="col-sm-5">
								<textarea class="form-control" name="bio" id="bio" required>{{ old('bio',@$user->bio) }}</textarea>
							</div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Achievements <i class="text-danger">*</i></label>
                            <div class="col-sm-5">
								<textarea class="form-control" name="achievements" id="achievements" required>{{ old('achievements',@$user->achievements) }}</textarea>
							</div>
                        </div>
                    
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Photo</label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                                <input type="hidden" name="photo" id="photo" value="">
                                                <input type="file" name="file_photo" id="imagefile" accept="image/*" class="file-input">
                                                <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                                    <img src="{{ @$user->photo ? asset('storage/uploads/users/'.@$user->photo) : asset('images/default.png') }}" height="30">
                                                </span>
                                            </div>
                                            <input type="text" class="form-control" disabled placeholder="Upload Image" value="{{@$user->photo}}">
                                            <input type="hidden" name="oldPhoto" value="{{@$user->photo}}">
                                            <div class="input-group-append">
                                                <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                            </div>
                                        </div>
                                <span id="fileerr" class="help-block" style="color:red;font-size:14px;"></span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Company Name<i class="text-danger">*</i></label>
                                <div class="col-sm-5">
                                    <input type='text' name="company_name"  class="form-control"  value="{{ old('company_name',@$user->company_name) }}" placeholder="Company Name" required>

                                </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Company Logo</label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                                <input type="hidden" name="company_logo" id="company_logo" value="">
                                                <input type="file" name="file_logo" id="imagefile" accept="image/*" class="file-input">
                                                <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                                    <img src="{{ @$user->company_logo ? asset('storage/uploads/users/'.@$user->company_logo) : asset('images/default.png') }}" height="30">
                                                </span>
                                            </div>
                                            <input type="text" class="form-control" disabled placeholder="Upload Image" value="{{@$user->company_logo}}">
                                            <input type="hidden" name="oldPhoto" value="{{@$user->company_logo}}">
                                            <div class="input-group-append">
                                                <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                            </div>
                                        </div>
                                <span id="fileerr" class="help-block" style="color:red;font-size:14px;"></span>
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
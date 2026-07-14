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
                        <label for="ingredients" class="col-sm-2 control-label">Category Name<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                                <input type='text' name="category_name"  class="form-control"  value="{{ old('category_name',@$servicing_tool_category->category_name) }}" placeholder="Category Name" required>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Thumbnail Image<i class="text-danger">*</i></label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <input type="hidden" name="photo" id="photo" value="">
                                        <input type="file" name="file" id="imagefile" accept="image/*"  class="file-input">
                                        <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                            <img src="{{ @$servicing_tool_category->thumbnail_image ? asset('storage/uploads/servicing_tools/'.@$servicing_tool_category->thumbnail_image) : asset('images/default.png') }}" height="30">
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" disabled placeholder="Upload Image" value="{{@$servicing_tool_category->thumbnail_image}}">
                                    <input type="hidden" name="oldPhoto" value="{{@$servicing_tool_category->thumbnail_image}}">
                                    <div class="input-group-append">
                                        <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                    </div>
                                </div>
                                <span id="fileerr" class="help-block" style="color:red;font-size:14px;"></span>
                                
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputIcon" class="col-sm-2 control-label">Icon (Optional, PNG only, max 500x500)</label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <input type="file" name="icon" id="iconfile" accept="image/png" class="file-input">
                                        <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                            <img src="{{ @$servicing_tool_category->icon ? asset('storage/uploads/servicing_tools/'.@$servicing_tool_category->icon) : asset('images/default.png') }}" height="30">
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" disabled placeholder="Upload Icon" value="{{@$servicing_tool_category->icon}}">
                                    <div class="input-group-append">
                                        <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                    </div>
                                </div>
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
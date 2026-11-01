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
                        <!-- Parent Category selection for nested categories -->
                        <div class="form-group row">
                            <label for="parent_id" class="col-sm-2 control-label">Parent Category</label>
                            <div class="col-sm-5">
                                <select name="parent_id" id="parent_id" class="form-control select2" style="width: 100%;">
                                    <option value="">-- None (Root Category) --</option>
                                    @if(isset($parent_categories))
                                        @foreach($parent_categories as $parent)
                                            <option value="{{ $parent->id }}" {{ ($parent->id == old('parent_id', @$marketing_category->parent_id)) ? 'selected' : '' }}>
                                                {{ $parent->category_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <small class="form-text text-muted">Leave empty to keep as a top-level root category, or select a parent to nest as a subcategory.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="ingredients" class="col-sm-2 control-label">Category Name<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <input type='text' name="category_name" id="category_name" class="form-control" value="{{ old('category_name',@$marketing_category->category_name) }}" placeholder="Category Name" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Thumbnail Image<i class="text-danger">*</i></label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <input type="hidden" name="photo" id="photo" value="">
                                        <input type="file" name="file" id="imagefile" accept="image/*" class="file-input">
                                        <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                            <img src="{{ @$marketing_category->thumbnail_image ?  asset('storage/uploads/marketing/'.@$marketing_category->thumbnail_image): asset('images/default.png') }}" height="30">
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" disabled placeholder="Upload Image" value="{{@$marketing_category->thumbnail_image}}">
                                    <input type="hidden" name="oldPhoto" value="{{@$marketing_category->thumbnail_image}}">
                                    <div class="input-group-append">
                                        <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                    </div>
                                </div>
                                <span id="fileerr" class="help-block" style="color:red;font-size:14px;"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="inputIcon" class="col-sm-2 control-label">Icon (Optional, PNG only, max 512x512)</label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <input type="file" name="icon" id="iconfile" accept="image/png" class="file-input">
                                        <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                            <img src="{{ @$marketing_category->icon ? asset('storage/uploads/marketing/'.@$marketing_category->icon) : asset('images/default.png') }}" height="30">
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" disabled placeholder="Upload Icon" value="{{@$marketing_category->icon}}">
                                    <div class="input-group-append">
                                        <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                    </div>
                                </div>
                                <span id="iconerr" class="help-block" style="color:red;font-size:14px;"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-2 col-sm-10">
                                <button type="submit" class="btn btn-dark ">Submit</button>
                                <a href="{{ route('marketing_cat_admin') }}" class="btn btn-secondary ml-2">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

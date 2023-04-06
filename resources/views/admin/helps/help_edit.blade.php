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
                        <label for="ingredients" class="col-sm-2 control-label">Help Category<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <div class="input-group">
                                <select id="help_category_id" name="help_category_id" class="form-control" placeholder="Select help category">
                                    @foreach($help_category as $cat)
                                        <option value="{{ $cat->id }}" {{($cat->id == @$help->help_category_id) ? "selected" : ""}} > {{ $cat->category_name }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ingredients" class="col-sm-2 control-label">Title<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <input type='text' name="title"  class="form-control"  value="{{ old('title',@$help->title) }}" placeholder="Title" required>

                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ingredients" class="col-sm-2 control-label">Video Link</label>
                        <div class="col-sm-5">
                           <textarea class="form-control" name="video_link" id="video_link" required>{{ old('video_link',@$help->video_link) }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="inputName" class="col-sm-2 control-label">Description</label>
                        <div class="col-sm-5">  
                            <textarea class="form-control" cols="4" rows="4" name="description" id="description" required>{{ old('description',@$help->description) }}</textarea>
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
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
                            <label for="ingredients" class="col-sm-2 control-label">Marketing Category<i class="text-danger">*</i></label>
                            <div class="col-sm-5">
                                <div class="input-group">
                                    <select id="marketing_category_id" name="marketing_category_id" class="form-control" placeholder="Select marketing category">
                                        @foreach($marketing_category as $cat)
                                            <option value="{{ $cat->id }}" {{($cat->id == @$marketing->marketing_category_id) ? "selected" : ""}} > {{ $cat->category_name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Poster (Optional if Video Link is provided)</label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <input type="hidden" name="photo" id="photo" value="">
                                        <input type="file" name="file" id="imagefile" accept="image/*" class="file-input">
                                        <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                            <img src="{{ @$marketing->poster ? asset('storage/uploads/marketing/'.@$marketing->poster) : asset('images/default.png') }}" height="30">
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" disabled placeholder="Upload Image" value="{{@$marketing->poster}}">
                                    <input type="hidden" name="oldPhoto" value="{{@$marketing->poster}}">
                                    <div class="input-group-append">
                                        <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                    </div>
                                </div>
                                <span id="fileerr" class="help-block" style="color:red;font-size:14px;"></span>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Remarks</label>
                            <div class="col-sm-5">
                                <textarea class="form-control" name="remarks" id="remarks">{{ old('remarks',@$marketing->remarks) }}</textarea>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="vimeo_link" class="col-sm-2 control-label">Vimeo Video Link</label>
                            <div class="col-sm-5">
                                <input type="url" class="form-control" name="vimeo_link" id="vimeo_link" value="{{ old('vimeo_link', @$marketing->vimeo_link) }}" placeholder="https://vimeo.com/... (optional)">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">New ?</label>
                            <div class="col-sm-5">
                                <select name="is_new" id="is_new" class="form-control">
                                    <option value="">-- Select Option --</option>
                                    <option value="true" {{ old('is_new',@$download->is_new) == "true" ? 'selected' : '' }}>Yes</option>
                                    <option value="false" {{ old('is_new',@$download->is_new) == "false" ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Expiry Days Count</label>
                            <div class="col-sm-5">
                                <input name="is_new_expiry" id="is_new_expiry" type="number" value="{{ old('is_new_expiry',@$download->is_new_days) }}" placeholder="Enter Days Count" class="form-control" />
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

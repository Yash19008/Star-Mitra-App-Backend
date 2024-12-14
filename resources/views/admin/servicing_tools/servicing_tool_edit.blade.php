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
                        <label for="ingredients" class="col-sm-2 control-label">Servicing Tools Category<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <div class="input-group">
                                <select id="servicing_tools_category_id" name="servicing_tools_category_id" class="form-control" placeholder="Select servicing tool category" required>
                                    @foreach($servicing_tool_category as $cat)
                                        <option value="{{ $cat->id }}" {{($cat->id == @$servicing_tools->servicing_tools_category_id) ? "selected" : ""}} > {{ $cat->category_name }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Link</label>
                            <div class="col-sm-5">
                                <input type='text' name="link"  class="form-control"  value="{{ old('link',@$servicing_tools->link) }}" placeholder="Link">

                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">File<i class="text-danger">*</i></label>
                            <div class="col-sm-5 ">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                                <input type="hidden" name="file_name" id="file_name" value="">
                                                <input type="file" name="file" id="imagefile" accept="image/*" class="file-input">

                                            </div>
                                            <input type="text" class="form-control" disabled placeholder="Upload Image" value="{{@$servicing_tools->file_name}}">
                                            <input type="hidden" name="oldPhoto" value="{{@$servicing_tools->file_name}}">
                                            <div class="input-group-append">
                                                <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                            </div>
                                        </div>
                                <span id="fileerr" class="help-block" style="color:red;font-size:14px;"></span>
                                </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Remark</label>
                            <div class="col-sm-5">
                                <textarea class="form-control" name="remark" id="remark">{{ old('remarks',@$servicing_tools->remarks) }}</textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Message</label>
                            <div class="col-sm-5">
                                <textarea class="form-control" name="message" id="message">{{ old('message',@$servicing_tools->message) }}</textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">New ?</label>
                            <div class="col-sm-5">
                                <select name="is_new" id="is_new" class="form-control">
                                    <option value="">-- Select Option --</option>
                                    <option value="true" {{ old('is_new',@$servicing_tools->is_new) == "true" ? 'selected' : '' }}>Yes</option>
                                    <option value="false" {{ old('is_new',@$servicing_tools->is_new) == "false" ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputName" class="col-sm-2 control-label">Expiry Days Count</label>
                            <div class="col-sm-5">
                                <input name="is_new_expiry" id="is_new_expiry" type="number" value="{{ old('is_new_expiry',@$servicing_tools->is_new_days) }}" placeholder="Enter Days Count" class="form-control" />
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

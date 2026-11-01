@extends('admin.page')

@section('title', $title)

@section('content_header')
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="content-header">{{ @$title }}</div>
    </div>
</div>
@include('admin.include.notification')

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12 table-responsive">
        <div class="card card-primary">
            <form class="form-horizontal" id="{{ $frn_id }}" novalidate action="{{ $action }}" method="post">
                {{ csrf_field() }}
                <div class="card-body">
                    <div class="form-group row">
                        <label for="name" class="col-sm-2 control-label">Content Type Name<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', @$content_type->name) }}" placeholder="e.g. PDF, Web Link, Excel Tool" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="slug" class="col-sm-2 control-label">Slug</label>
                        <div class="col-sm-5">
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', @$content_type->slug) }}" placeholder="e.g. web-link (leave empty to auto-generate)">
                            <small class="form-text text-muted">Optional custom slug. If left blank, it will be automatically generated from the name.</small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="is_active" class="col-sm-2 control-label">Status</label>
                        <div class="col-sm-5">
                            <select name="is_active" id="is_active" class="form-control">
                                <option value="yes" {{ old('is_active', @$content_type->is_active ?? 'yes') == 'yes' ? 'selected' : '' }}>Active</option>
                                <option value="no" {{ old('is_active', @$content_type->is_active) == 'no' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-2 col-sm-10">
                            <button type="submit" class="btn btn-dark">Submit</button>
                            <a href="{{ route('content_types_admin') }}" class="btn btn-secondary ml-2">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@stop


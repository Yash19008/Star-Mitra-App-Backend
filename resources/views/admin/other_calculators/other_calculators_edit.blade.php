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
                        <label for="other_calculator_category_id" class="col-sm-2 control-label">Category<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <div class="input-group">
                                <select id="other_calculator_category_id" name="other_calculator_category_id" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach($other_calculator_category as $cat)
                                        <option value="{{ $cat->id }}" {{ ($cat->id == old('other_calculator_category_id', @$other_calculator->other_calculator_category_id)) ? "selected" : "" }}>
                                            {{ $cat->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="content_type_id" class="col-sm-2 control-label">Content Type</label>
                        <div class="col-sm-5">
                            <select id="content_type_id" name="content_type_id" class="form-control">
                                <option value="">-- Select Content Type (Optional) --</option>
                                @foreach($content_types as $type)
                                    <option value="{{ $type->id }}" {{ ($type->id == old('content_type_id', @$other_calculator->content_type_id)) ? "selected" : "" }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="link" class="col-sm-2 control-label">Link<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <input type="text" name="link" id="link" class="form-control" value="{{ old('link', @$other_calculator->link) }}" placeholder="https://example.com/calculator" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="remark" class="col-sm-2 control-label">Remark</label>
                        <div class="col-sm-5">
                            <textarea class="form-control" name="remark" id="remark" rows="3" placeholder="Enter remarks (optional)">{{ old('remark', @$other_calculator->remarks) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="is_new" class="col-sm-2 control-label">New ?</label>
                        <div class="col-sm-5">
                            <select name="is_new" id="is_new" class="form-control">
                                <option value="">-- Select Option --</option>
                                <option value="true" {{ old('is_new', @$other_calculator->is_new) == "true" ? 'selected' : '' }}>Yes</option>
                                <option value="false" {{ old('is_new', @$other_calculator->is_new) == "false" ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="is_new_expiry" class="col-sm-2 control-label">Expiry Days Count</label>
                        <div class="col-sm-5">
                            <input name="is_new_expiry" id="is_new_expiry" type="number" min="1" value="{{ old('is_new_expiry', @$other_calculator->is_new_days) }}" placeholder="Enter Days Count" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-2 col-sm-10">
                            <button type="submit" class="btn btn-dark">Submit</button>
                            <a href="{{ route('other_calculators_admin') }}" class="btn btn-secondary ml-2">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@extends('admin.page')

@section('title', $title)
@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="my-3">
                <h4 class="card-title">{{ $title }}</h4>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card card-primary">
                <form class="form-horizontal" action="{{ route('admin.mediclaim_calculator.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Category Name<i class="text-danger">*</i></label>
                            <div class="col-sm-6">
                                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}"
                                    maxlength="191" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">URL<i class="text-danger">*</i></label>
                            <div class="col-sm-6">
                                <input type="url" name="url" class="form-control" value="{{ old('url', $category->url) }}"
                                    maxlength="500" required>
                                <small class="form-text text-muted">Must start with http:// or https://</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Sort Order</label>
                            <div class="col-sm-3">
                                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', max(1, (int) $category->sort_order)) }}"
                                    min="1" max="999999">
                                <small class="form-text text-muted">Starts from 1. Lower numbers appear first.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Show / Hide<i class="text-danger">*</i></label>
                            <div class="col-sm-4">
                                <select name="is_active" class="form-control" required>
                                    <option value="1" {{ old('is_active', $category->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Visible (Show)</option>
                                    <option value="0" {{ old('is_active', $category->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Hidden (Hide)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.mediclaim_calculator.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

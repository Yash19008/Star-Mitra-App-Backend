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
                <form class="form-horizontal" action="{{ route('admin.mediclaim_calculator.products.update', $product->id) }}" method="POST">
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
                            <label class="col-sm-2 control-label">Category<i class="text-danger">*</i></label>
                            <div class="col-sm-6">
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}{{ $cat->is_active ? '' : ' (Hidden)' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Product Name<i class="text-danger">*</i></label>
                            <div class="col-sm-6">
                                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}"
                                    maxlength="191" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Product ID<i class="text-danger">*</i></label>
                            <div class="col-sm-6">
                                <input type="text" name="product_id" class="form-control" value="{{ old('product_id', $product->product_id) }}"
                                    maxlength="100" required>
                                <small class="form-text text-muted">Unique string identifier mapped to the mobile app.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">URL</label>
                            <div class="col-sm-6">
                                <input type="url" name="url" class="form-control" value="{{ old('url', $product->url) }}"
                                    placeholder="https://example.com/product-calculator (optional)" maxlength="500">
                                <small class="form-text text-muted">Optional. Leave blank to use the category's URL by default. Must start with http:// or https:// if provided.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Sort Order</label>
                            <div class="col-sm-3">
                                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', max(1, (int) $product->sort_order)) }}"
                                    min="1" max="999999">
                                <small class="form-text text-muted">Starts from 1. Lower numbers appear first.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Is Upcoming<i class="text-danger">*</i></label>
                            <div class="col-sm-4">
                                <select name="is_upcoming" class="form-control" required>
                                    <option value="0" {{ old('is_upcoming', $product->is_upcoming ? '1' : '0') == '0' ? 'selected' : '' }}>No (Live)</option>
                                    <option value="1" {{ old('is_upcoming', $product->is_upcoming ? '1' : '0') == '1' ? 'selected' : '' }}>Yes (Upcoming)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Show / Hide<i class="text-danger">*</i></label>
                            <div class="col-sm-4">
                                <select name="is_active" class="form-control" required>
                                    <option value="1" {{ old('is_active', $product->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Visible (Show)</option>
                                    <option value="0" {{ old('is_active', $product->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Hidden (Hide)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.mediclaim_calculator.products.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

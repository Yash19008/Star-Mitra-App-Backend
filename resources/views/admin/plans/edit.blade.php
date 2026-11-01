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
    <div class="col-md-12 col-sm-12 col-xs-12 table-responsive">
        <div class="card card-primary">
            <form class="form-horizontal" action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">Plan Name<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <input type="text" name="name" class="form-control" value="{{ old('name', $plan->name) }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">In Development<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <select name="in_development" class="form-control" required>
                                <option value="0" {{ old('in_development', $plan->in_development ? '1' : '0') == '0' ? 'selected' : '' }}>No (Live)</option>
                                <option value="1" {{ old('in_development', $plan->in_development ? '1' : '0') == '1' ? 'selected' : '' }}>Yes (In Development)</option>
                            </select>
                            <small class="form-text text-muted">Flag to mark whether this plan is still under configuration or ready for production.</small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">Status<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <select name="is_active" class="form-control" required>
                                <option value="1" {{ old('is_active', $plan->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', $plan->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

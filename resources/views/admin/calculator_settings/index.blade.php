@extends('admin.page')

@section('title', $title)
@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="my-3">
                <h4 class="card-title mb-0">{{ $title }}</h4>
                <small class="text-muted">Manage fixed URLs for BNPL Calculator and Renewal Calculator.</small>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card card-primary">
                <form class="form-horizontal" action="{{ route('admin.calculator_settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @foreach ($settings as $setting)
                            <div class="form-group row align-items-center">
                                <label for="setting-{{ $setting['key'] }}" class="col-sm-3 control-label font-weight-bold">
                                    {{ $setting['label'] }}
                                    <small class="d-block text-muted font-weight-normal">Key: <code>{{ $setting['key'] }}</code></small>
                                </label>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <input
                                            type="url"
                                            id="setting-{{ $setting['key'] }}"
                                            name="{{ $setting['key'] }}"
                                            class="form-control"
                                            value="{{ old($setting['key'], $setting['value']) }}"
                                            placeholder="https://example.com/{{ str_replace('_', '-', $setting['key']) }}"
                                            maxlength="500"
                                        >
                                        @if (!empty($setting['value']))
                                            <div class="input-group-append">
                                                <a href="{{ $setting['value'] }}" target="_blank" rel="noopener noreferrer"
                                                    class="btn btn-outline-secondary" title="Open link">
                                                    <i class="ft-external-link"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    <small class="form-text text-muted">Optional. Leave blank to clear. Must start with http:// or https:// if provided.</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="ft-save mr-1"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

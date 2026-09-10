@extends('admin.page')

@section('title', 'Edit Popup')

@section('content')
@section('extra_css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endsection

<div class="row">
    <div class="col-12">
        <div class="content-header">Edit Popup</div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12 table-responsive">
        <div class="card card-primary">
            <form class="form-horizontal" action="{{ route('admin.popups.update', $popup->id) }}" method="POST" enctype="multipart/form-data">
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
                        <label class="col-sm-2 control-label">Type<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <select name="type" class="form-control" required id="popupType">
                                <option value="one_time" {{ old('type', $popup->type) == 'one_time' ? 'selected' : '' }}>One Time</option>
                                <option value="validity" {{ old('type', $popup->type) == 'validity' ? 'selected' : '' }}>Validity</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">Current Image</label>
                        <div class="col-sm-5">
                            <img src="{{ $popup->image_url }}" width="150" class="mb-2"><br>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/png, image/jpeg, image/gif">
                            <small class="text-danger"><b>Note:</b> Leave empty to keep current image. Allowed formats: PNG, JPG, GIF. Max file size: 2MB.</small>
                            @error('image')
                                <span class="text-danger d-block mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">Title</label>
                        <div class="col-sm-5">
                            <input type="text" name="title" class="form-control" value="{{ old('title', $popup->title) }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">Content (HTML)</label>
                        <div class="col-sm-8">
                            <textarea name="content" id="summernote" class="form-control" rows="5">{{ old('content', $popup->content) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">Link (Optional)</label>
                        <div class="col-sm-5">
                            <input type="url" name="link" class="form-control" value="{{ old('link', $popup->link) }}">
                        </div>
                    </div>

                    <div id="validityDates" style="display: {{ old('type', $popup->type) == 'validity' ? 'block' : 'none' }};">
                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Start Date</label>
                            <div class="col-sm-5">
                                <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date', $popup->start_date ? $popup->start_date->format('Y-m-d\TH:i') : '') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 control-label">Expiry Date</label>
                            <div class="col-sm-5">
                                <input type="datetime-local" name="expiry_date" class="form-control" value="{{ old('expiry_date', $popup->expiry_date ? $popup->expiry_date->format('Y-m-d\TH:i') : '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">Is Active<i class="text-danger">*</i></label>
                        <div class="col-sm-5">
                            <select name="is_active" class="form-control" required>
                                <option value="yes" {{ old('is_active', $popup->is_active) == 'yes' ? 'selected' : '' }}>Yes</option>
                                <option value="no" {{ old('is_active', $popup->is_active) == 'no' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.popups.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('popupType').addEventListener('change', function() {
        if(this.value === 'validity') {
            document.getElementById('validityDates').style.display = 'block';
        } else {
            document.getElementById('validityDates').style.display = 'none';
        }
    });
</script>
@endsection

@section('extra_js')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>
@endsection

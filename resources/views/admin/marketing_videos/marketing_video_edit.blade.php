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
                    <!-- Improved Category Selection System (Cascading + Quick Search) -->
                    @include('admin.include.category_selector', [
                        'input_name' => 'marketing_video_category_id',
                        'label' => 'Video Category',
                        'categories' => $marketing_category,
                        'selected_id' => old('marketing_video_category_id', @$marketing->marketing_video_category_id),
                        'col_label' => 'col-sm-2',
                        'col_input' => 'col-sm-6'
                    ])

                    <!-- YouTube Video Link -->
                    <div class="form-group row">
                        <label for="youtube_link" class="col-sm-2 control-label">YouTube Video Link</label>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-danger text-white"><i class="fa fa-youtube-play"></i></span>
                                </div>
                                <input type="url" class="form-control" name="youtube_link" id="youtube_link" value="{{ old('youtube_link', @$marketing->youtube_link) }}" placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/...">
                            </div>
                            <small class="form-text text-muted">Supports standard YouTube URLs, short links (youtu.be), and shorts.</small>
                        </div>
                    </div>

                    <!-- Vimeo Video Link -->
                    <div class="form-group row">
                        <label for="vimeo_link" class="col-sm-2 control-label">Vimeo Video Link</label>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-white" style="background-color: #1ab7ea;"><i class="fa fa-vimeo"></i></span>
                                </div>
                                <input type="url" class="form-control" name="vimeo_link" id="vimeo_link" value="{{ old('vimeo_link', @$marketing->vimeo_link) }}" placeholder="https://vimeo.com/...">
                            </div>
                            <small class="form-text text-muted">Supports Vimeo video URLs and channels.</small>
                        </div>
                    </div>

                    <!-- Poster / Thumbnail Upload -->
                    <div class="form-group row">
                        <label for="imagefile" class="col-sm-2 control-label">Thumbnail / Poster (Optional)</label>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <input type="hidden" name="photo" id="photo" value="">
                                    <input type="file" name="file" id="imagefile" accept="image/*" class="file-input">
                                    <span class="input-group-addon file-input-img-span" style="overflow: hidden;">
                                        <img src="{{ @$marketing->poster ? asset('storage/uploads/marketing_videos/'.@$marketing->poster) : asset('images/default.png') }}" height="30">
                                    </span>
                                </div>
                                <input type="text" class="form-control" disabled placeholder="Upload Thumbnail Image" value="{{@$marketing->poster}}">
                                <input type="hidden" name="oldPhoto" value="{{@$marketing->poster}}">
                                <div class="input-group-append">
                                    <button class="file-input-browse btn btn-dark" type="button"><i class="glyphicon glyphicon-search"></i> Browse</button>
                                </div>
                            </div>
                            <span id="fileerr" class="help-block" style="color:red;font-size:14px;"></span>
                        </div>
                    </div>

                    <!-- Remarks / Title -->
                    <div class="form-group row">
                        <label for="remarks" class="col-sm-2 control-label">Remarks / Description</label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="remarks" id="remarks" rows="3" placeholder="Enter video remarks or description...">{{ old('remarks', @$marketing->remarks) }}</textarea>
                        </div>
                    </div>

                    <!-- Free / Paid Toggle Selection -->
                    <div class="form-group row">
                        <label for="is_paid" class="col-sm-2 control-label">Free / Paid <i class="text-danger">*</i></label>
                        <div class="col-sm-6">
                            <select name="is_paid" id="is_paid" class="form-control" required>
                                <option value="free" {{ old('is_paid', @$marketing->is_paid) == 'free' ? 'selected' : '' }}>Free</option>
                                <option value="paid" {{ old('is_paid', @$marketing->is_paid) == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                            <small class="form-text text-muted">Designates whether this video is freely accessible or paid content.</small>
                        </div>
                    </div>

                    <!-- Is New Flag -->
                    <div class="form-group row">
                        <label for="is_new" class="col-sm-2 control-label">New ?</label>
                        <div class="col-sm-6">
                            <select name="is_new" id="is_new" class="form-control">
                                <option value="">-- Select Option --</option>
                                <option value="true" {{ old('is_new', @$marketing->is_new) == "true" ? 'selected' : '' }}>Yes</option>
                                <option value="false" {{ old('is_new', @$marketing->is_new) == "false" ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Expiry Days Count -->
                    <div class="form-group row">
                        <label for="is_new_expiry" class="col-sm-2 control-label">Expiry Days Count</label>
                        <div class="col-sm-6">
                            <input name="is_new_expiry" id="is_new_expiry" type="number" min="0" value="{{ old('is_new_expiry', @$marketing->is_new_days) }}" placeholder="Enter Days Count (e.g. 7)" class="form-control" />
                        </div>
                    </div>

                    <!-- Submit / Back -->
                    <div class="form-group row mt-4">
                        <div class="offset-sm-2 col-sm-10">
                            <button type="submit" class="btn btn-primary mr-2"><i class="ft-check mr-1"></i> Submit</button>
                            <a href="{{ route('marketing_videos_admin') }}" class="btn btn-secondary"><i class="ft-x mr-1"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@extends('admin.page')

@section('title', $title)
@section('content_header')
<div class="row">
    <div class="col-12">
        <div class="my-3">
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-plus mr-1"></i>
                    <a href="{{route('marketing_videos_admin.add')}}" class="buttons"><span>Create Video</span></a>
                </span>
            </button>
            <button class="btn btn-primary mr-2">
                <span class="d-flex align-items-center">
                    <i class="ft-folder mr-1"></i>
                    <a href="{{route('marketing_video_cat_admin')}}" class="buttons"><span>Video Categories</span></a>
                </span>
            </button>
        </div>
    </div>
</div>
@stop

@section('content')

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="dataTables_filter custom-filter">
                            <form action="{{route('marketing_videos_admin')}}" method="get">
                                <div class="justify-content-end row" style="margin-right:2px;margin-bottom:10px">
                                    <input type="text" class="form-control input-crtl search-box col-sm-3" name="search" value="{{@$search}}" placeholder="Search by title or category..." style="font-size:14px;line-height:1.0;box-shadow:none;">
                                    <button class="btn btn-default" style="width: 39px;border:1px solid #ced4da;border-top-left-radius: unset;border-bottom-left-radius: unset;" type="submit"><i class="fa fa-search"></i></button>
                                    @if(@$search!='')
                                    <div class="ml-1" style="width:auto;">
                                        <a href="{{route('marketing_videos_admin')}}" class="btn btn-dark btn-md btn-block">ALL</a>
                                    </div>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <table id="marketing_videos_table" class="table table-bordered table-responsive">
                            <thead>
                            <tr>
                                <th width="140">Thumbnail</th>
                                <th width="180">Category</th>
                                <th width="220">Video Links</th>
                                <th width="240">Remarks / Title</th>
                                <th width="90" class="text-center">Is New</th>
                                <th width="130" class="text-center"><a>Free / Paid<i class="ml-1"></i></a></th>
                                <th width="110" class="text-center"><a>Status<i class="ml-1"></i></a></th>
                                <th width="110" class="text-center"><a>Action<i class="ml-1"></i></a></th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($results->total() == 0)
                                <tr class="data">
                                    <td colspan="8" align="center">No Marketing Videos Found</td>
                                </tr>
                            @else
                                @foreach($results as $key => $row)
                                    <tr class="data module-list" id="data-{{ $row->id }}">
                                        <td class="img-td">
                                            <div class="text-center">
                                                <img style="width:110px;height:70px;object-fit:cover;border-radius:4px;" src="{{ $row->poster ? asset('storage/uploads/marketing_videos/'.@$row->poster) : asset('images/default.png') }}" class="list-image-prof" alt="Poster">
                                            </div>
                                        </td>
                                        <td class="img-td">
                                            @if(@$row->marketing_video_category->parent)
                                                <span class="text-muted small d-block"><i class="ft-folder mr-1"></i>{{ $row->marketing_video_category->parent->category_name }}</span>
                                                <span class="font-weight-bold text-dark"><i class="ft-corner-down-right mr-1 text-primary"></i>{{ $row->marketing_video_category->category_name }}</span>
                                            @elseif(@$row->marketing_video_category)
                                                <span class="font-weight-bold text-dark"><i class="ft-folder mr-1 text-primary"></i>{{ $row->marketing_video_category->category_name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column" style="gap: 4px;">
                                                @if(!empty($row->youtube_link))
                                                    <a href="{{ $row->youtube_link }}" target="_blank" class="badge badge-danger text-white py-1 px-2" style="font-size: 11px; text-decoration: none; width: fit-content;">
                                                        <i class="fa fa-youtube-play mr-1"></i> YouTube <i class="ft-external-link ml-1"></i>
                                                    </a>
                                                @endif
                                                @if(!empty($row->vimeo_link))
                                                    <a href="{{ $row->vimeo_link }}" target="_blank" class="badge badge-info text-white py-1 px-2" style="font-size: 11px; text-decoration: none; width: fit-content; background-color: #1ab7ea;">
                                                        <i class="fa fa-vimeo mr-1"></i> Vimeo <i class="ft-external-link ml-1"></i>
                                                    </a>
                                                @endif
                                                @if(empty($row->youtube_link) && empty($row->vimeo_link))
                                                    <span class="text-muted" style="font-size: 12px;">No video link</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="img-td">{{ @$row->remarks ? $row->remarks : '-' }}</td>
                                        <td class="text-center">
                                            @if($row->is_new == "true")
                                                <span class="badge badge-pill badge-primary">Yes</span>
                                            @else
                                                <span class="badge badge-pill badge-secondary">No</span>
                                            @endif
                                        </td>
                                        <td class="text-center stusBtn-td">
                                            <div class="custom-control custom-switch custom-control-inline mb-1 mb-xl-0" style="display:inline-flex; justify-content:center; align-items:center;">
                                                <input type="checkbox" class="custom-control-input paid-switch" id="paid-switch-{{$row->id}}" data-id="{{$row->id}}" data-table="{{$tbl}}" {{$row->is_paid == 'paid' ? 'checked' : ''}} style="cursor:pointer;">
                                                <label class="custom-control-label mr-1" for="paid-switch-{{$row->id}}" style="cursor:pointer;">
                                                    <span class="badge {{ $row->is_paid == 'paid' ? 'badge-warning' : 'badge-success' }} paid-badge" id="paid-badge-{{$row->id}}" style="font-size: 11px;">
                                                        {{ ucfirst($row->is_paid ?? 'free') }}
                                                    </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td class="text-center stusBtn-td">
                                            <div class="custom-switch custom-control-inline mb-1 mb-xl-0" style="display:flex; justify-content:center;">
                                                <input type="checkbox" class="custom-control-input switch" id="custom-switch-{{$row->id}}" {{$row->is_active == 'yes' ? 'checked' : ''}}>
                                                <label class="custom-control-label mr-1" for="custom-switch-{{$row->id}}">
                                                </label>
                                            </div>
                                        </td>
                                        <td class="text-center list-action actBtn-td">
                                            <a href="{{ route('marketing_videos_admin.edit', ['any' => $row->id]) }}" class="" data-toggle="tooltip" title="Edit"><i class="ft-edit-2 font-medium-3 mr-2"></i></a>
                                            <a href="javascript:;" class="delete" data-toggle="tooltip" data-module="{{@$main_module}}" title="Delete"><i class="ft-trash-2 font-medium-3 mr-2 text-danger"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                {{ $results->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="hdn" value="{{$tbl}}">
@stop

@section('extra_js')
<script>
$(document).ready(function() {
    $(document).off('change', '.paid-switch').on('change', '.paid-switch', function() {
        var ele = $(this);
        var id = ele.data('id') || ele.closest('tr').attr('id').replace('data-', '');
        var tbl = ele.data('table') || $('#hdn').val();
        var badge = $('#paid-badge-' + id);
        var postUrl = (typeof siteUrl !== 'undefined' ? siteUrl : '{{ url("/admin") }}') + '/status-paid';

        ele.prop('disabled', true);
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
            url: postUrl,
            type: 'POST',
            data: { id: id, tbl: tbl },
            dataType: 'json',
            success: function(res) {
                ele.prop('disabled', false);
                if (res.code == 1) {
                    if (res.is_paid === 'paid') {
                        badge.removeClass('badge-success').addClass('badge-warning').text('Paid');
                        ele.prop('checked', true);
                    } else {
                        badge.removeClass('badge-warning').addClass('badge-success').text('Free');
                        ele.prop('checked', false);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message || 'Access status updated successfully');
                    }
                } else {
                    ele.prop('checked', !ele.prop('checked'));
                    if (typeof errormsg === 'function') {
                        errormsg(res.message || 'Failed to update access status', 5000);
                    }
                }
            },
            error: function() {
                ele.prop('disabled', false);
                ele.prop('checked', !ele.prop('checked'));
                if (typeof errormsg === 'function') {
                    errormsg('Failed to update access status', 5000);
                }
            }
        });
    });
});
</script>
@stop

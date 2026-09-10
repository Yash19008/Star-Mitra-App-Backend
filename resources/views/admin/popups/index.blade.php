@extends('admin.page')

@section('title', 'Popups')

@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="my-3">
                <button class="btn btn-primary mr-2">
                    <span class="d-flex align-items-center">
                        <i class="ft-plus mr-1"></i>
                        <a href="{{ route('admin.popups.create') }}" class="buttons"
                            style="color:white;"><span>Create</span></a>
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
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="row">
                        <div class="col-sm-12">
                            <table id="example1" class="table table-bordered table-responsive w-100 d-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Active</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($popups->isEmpty())
                                        <tr class="data">
                                            <td colspan="6" class="text-center">No Result Found</td>
                                        </tr>
                                    @else
                                        @foreach ($popups as $popup)
                                            <tr>
                                                <td>{{ $popup->id }}</td>
                                                <td>{{ ucfirst($popup->type) }}</td>
                                                <td>{{ $popup->title ?? '-' }}</td>
                                                <td>
                                                    @if($popup->image_url)
                                                        <img src="{{ $popup->image_url }}" width="100" />
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ ucfirst($popup->is_active) }}</td>
                                                <td class="text-center">
                                                    <a href="{{ route('admin.popups.edit', $popup->id) }}" class=""
                                                        data-toggle="tooltip" title="Edit"><i
                                                            class="ft-edit-2 font-medium-3 mr-2"></i></a>
                                                    <form action="{{ route('admin.popups.destroy', $popup->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            style="background:none;border:none;color:#ff4961;cursor:pointer;"
                                                            onclick="return confirm('Are you sure?')" data-toggle="tooltip"
                                                            title="Delete"><i class="ft-trash-2 font-medium-3"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            {{ $popups->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

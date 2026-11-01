@extends('admin.page')

@section('title', 'Push Notifications')

@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="my-3 d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.push_notifications.create') }}" class="btn btn-primary">
                    <i class="ft-plus mr-1"></i> Create Push Notification
                </a>
                <div>
                    <span class="badge badge-info p-2" style="font-size: 14px;">
                        Token Coverage: {{ $tokenUsers }} / {{ $totalUsers }} users
                    </span>
                </div>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            @if (!$firebaseConfigured)
                <div class="alert alert-warning mb-3">
                    <strong><i class="ft-alert-triangle"></i> Firebase Not Configured!</strong><br>
                    To send push notifications, please download your Service Account JSON key from the Firebase Console and
                    place it at:
                    <code>{{ base_path(env('FIREBASE_CREDENTIALS', 'storage/app/firebase-service-account.json')) }}</code>.
                    Notifications will fail until this is set up.
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Frequency</th>
                                    <th>Status</th>
                                    <th>Scheduled At</th>
                                    <th>Sent / Failed</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($notifications as $notification)
                                    <tr>
                                        <td>{{ $notification->id }}</td>
                                        <td>
                                            <strong>{{ $notification->title }}</strong>
                                            @if(($notification->target_type ?? 'topic') === 'topic')
                                                <span class="badge badge-success ml-1"><i class="ft-radio"></i> {{ $notification->topic_name ?? 'all_users' }}</span>
                                            @else
                                                <span class="badge badge-secondary ml-1"><i class="ft-smartphone"></i> Tokens</span>
                                            @endif
                                        </td>
                                        <td>{{ ucfirst($notification->frequency) }}</td>
                                        <td>
                                            @php
                                                $badgeClass = match ($notification->status) {
                                                    'pending' => 'badge-info',
                                                    'sending' => 'badge-warning',
                                                    'sent' => 'badge-success',
                                                    'failed' => 'badge-danger',
                                                    'cancelled' => 'badge-secondary',
                                                    default => 'badge-light',
                                                };
                                            @endphp
                                            <span
                                                class="badge {{ $badgeClass }}">{{ ucfirst($notification->status) }}</span>
                                        </td>
                                        <td>
                                            @if ($notification->send_type === 'scheduled')
                                                {{ $notification->scheduled_at ? $notification->scheduled_at->format('Y-m-d H:i') : '-' }}
                                            @else
                                                <span class="text-muted">Immediate</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-success">{{ $notification->success_count }}</span> /
                                            <span
                                                class="text-danger">{{ $notification->sent_count - $notification->success_count }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.push_notifications.show', $notification->id) }}"
                                                class="btn btn-sm btn-info" title="View"><i class="ft-eye"></i></a>

                                            @if (in_array($notification->status, ['pending', 'failed']))
                                                <form
                                                    action="{{ route('admin.push_notifications.destroy', $notification->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to cancel this notification?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Cancel"><i
                                                            class="ft-x-circle"></i></button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No push notifications found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($notifications->total() > 0)
                        <div class="row align-items-center mt-3">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <div class="text-muted">
                                    Showing <span>{{ $notifications->firstItem() }} - {{ $notifications->lastItem() }}</span> of <span>{{ $notifications->total() }}</span> entries
                                </div>
                            </div>
                            <div class="col-md-6 d-flex justify-content-md-end justify-content-center">
                                {{ $notifications->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('admin.page')

@section('title', 'Push Notification Details')

@section('content_header')
    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">Push Notification Details</h3>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $notification->id }}</td>
                        </tr>
                        <tr>
                            <th>Title</th>
                            <td>{{ $notification->title }}</td>
                        </tr>
                        <tr>
                            <th>Body</th>
                            <td>{{ nl2br(e($notification->body)) }}</td>
                        </tr>
                        <tr>
                            <th>External Link</th>
                            <td>
                                @if($notification->link)
                                    <a href="{{ $notification->link }}" target="_blank" rel="noopener noreferrer">
                                        {{ $notification->link }} <i class="ft-external-link ml-1"></i>
                                    </a>
                                @else
                                    <span class="text-muted">None</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Target Audience</th>
                            <td>
                                @if(($notification->target_type ?? 'topic') === 'topic')
                                    <span class="badge badge-success">FCM Topic ({{ $notification->topic_name ?? 'all_users' }})</span>
                                @else
                                    <span class="badge badge-info">Individual User Tokens</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Schedule Type</th>
                            <td>{{ $notification->is_recurring ? 'Recurring' : 'One-Time' }}</td>
                        </tr>
                        @if(!$notification->is_recurring)
                        <tr>
                            <th>Send Type</th>
                            <td>{{ ucfirst($notification->send_type) }}</td>
                        </tr>
                        @else
                        <tr>
                            <th>Frequency</th>
                            <td>{{ ucfirst($notification->frequency) }}</td>
                        </tr>
                        @if($notification->frequency === 'weekly')
                        <tr>
                            <th>Day of Week</th>
                            <td>
                                @php
                                    $dayMap = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
                                @endphp
                                {{ $dayMap[$notification->recurring_day] ?? 'N/A' }}
                            </td>
                        </tr>
                        @elseif($notification->frequency === 'monthly')
                        <tr>
                            <th>Day of Month</th>
                            <td>{{ $notification->recurring_day }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Recurring Time</th>
                            <td>{{ $notification->recurring_time ? \Carbon\Carbon::parse($notification->recurring_time)->format('H:i') : 'N/A' }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Scheduled At</th>
                            <td>{{ $notification->scheduled_at ? $notification->scheduled_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Next Run At</th>
                            <td>{{ $notification->next_run_at ? $notification->next_run_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Last Sent At</th>
                            <td>{{ $notification->last_sent_at ? $notification->last_sent_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @php
                                    $badgeClass = match($notification->status) {
                                        'pending' => 'badge-info',
                                        'sending' => 'badge-warning',
                                        'sent' => 'badge-success',
                                        'failed' => 'badge-danger',
                                        'cancelled' => 'badge-secondary',
                                        default => 'badge-light'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ ucfirst($notification->status) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Total Targeted</th>
                            <td>{{ $notification->sent_count }}</td>
                        </tr>
                        <tr>
                            <th>Successful Sends</th>
                            <td class="text-success">{{ $notification->success_count }}</td>
                        </tr>
                        <tr>
                            <th>Failed Sends</th>
                            <td class="text-danger">{{ $notification->sent_count - $notification->success_count }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            @if($notification->image_url)
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Image Attachment</h4>
                    </div>
                    <div class="card-body">
                        <img src="{{ $notification->image_url }}" alt="Notification Image" class="img-fluid rounded mb-2">
                        <div class="mt-2">
                            <small class="text-muted d-block text-break"><strong>Sent URL:</strong> <a href="{{ $notification->image_url }}" target="_blank">{{ $notification->image_url }}</a></small>
                        </div>
                    </div>
                </div>
            @endif

            @if($notification->error_log)
                <div class="card bg-light">
                    <div class="card-header">
                        <h4 class="card-title text-danger">Error Log</h4>
                    </div>
                    <div class="card-body">
                        <pre style="white-space: pre-wrap; font-size: 12px;" class="text-danger">{{ $notification->error_log }}</pre>
                    </div>
                </div>
            @endif
            
            <div class="mt-3">
                <a href="{{ route('admin.push_notifications.index') }}" class="btn btn-secondary w-100">Back to List</a>
            </div>
        </div>
    </div>
@endsection

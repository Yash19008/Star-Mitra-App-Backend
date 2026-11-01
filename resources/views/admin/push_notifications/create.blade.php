@extends('admin.page')

@section('title', 'Create Push Notification')

@section('content_header')
    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">Create Push Notification</h3>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.push_notifications.store') }}" method="POST" enctype="multipart/form-data"
                        id="pushForm">
                        @csrf

                        <div class="form-group">
                            <label>Title *</label>
                            <input type="text" name="title" class="form-control" required value="{{ old('title') }}"
                                maxlength="255">
                        </div>

                        <div class="form-group">
                            <label>Body / Description *</label>
                            <textarea name="body" class="form-control" rows="3" required>{{ old('body') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Image (Optional)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Maximum file size: 2MB (Recommended: JPG/PNG under 1MB).</small>
                        </div>

                        <div class="form-group">
                            <label>External Link / Action URL (Optional)</label>
                            <input type="url" name="link" class="form-control" placeholder="https://example.com/promotions" value="{{ old('link') }}">
                            <small class="text-muted">Optional web link sent in custom data payload (<code>data['link']</code>) to direct users when tapped.</small>
                        </div>

                        <div class="card bg-light border p-3 mb-3 d-none">
                            <label class="font-weight-bold mb-2">Target Audience</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="target_type" id="targetTopic"
                                    value="topic" {{ old('target_type', 'topic') == 'topic' ? 'checked' : '' }}>
                                <label class="form-check-label font-weight-bold text-success" for="targetTopic">
                                    Broadcast to All Users via Topic (<code>all_users</code>)
                                    <span class="badge badge-success ml-1">Recommended for 30k+ Users</span>
                                </label>
                                <small class="text-muted d-block ml-4">Sends 1 single request to Google FCM. Google
                                    distributes instantly to all 30k+ devices in ~200ms with zero server load.</small>
                            </div>

                            <div class="form-check mt-3">
                                <input class="form-check-input" type="radio" name="target_type" id="targetTokens"
                                    value="all_tokens" {{ old('target_type') == 'all_tokens' ? 'checked' : '' }}>
                                <label class="form-check-label" for="targetTokens">
                                    Send to Individual Device Tokens in Database
                                </label>
                                <small class="text-muted d-block ml-4">Sends to each user token in database individually
                                    (useful for targeted testing).</small>
                            </div>

                            <div class="mt-3 ml-4">
                                <label class="small font-weight-bold text-muted">Topic Name:</label>
                                <input type="text" name="topic_name" id="topicNameInput"
                                    class="form-control form-control-sm col-md-4 d-inline-block ml-2"
                                    value="{{ old('topic_name', 'all_users') }}" placeholder="all_users">
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Schedule Type</h5>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_recurring" id="typeOneTime"
                                        value="0" {{ old('is_recurring', '0') == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="typeOneTime">One-Time</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_recurring" id="typeRecurring"
                                        value="1" {{ old('is_recurring') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="typeRecurring">Recurring</label>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4" id="oneTimeSection">
                            <div class="col-md-6">
                                <h5>Send Options (One-Time)</h5>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="send_type" id="sendNow"
                                        value="now" {{ old('send_type', 'now') == 'now' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="sendNow">Send Now</label>
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="radio" name="send_type" id="schedule"
                                        value="scheduled" {{ old('send_type') == 'scheduled' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="schedule">Schedule for Later</label>
                                </div>

                                <div class="form-group mt-3" id="scheduledAtGroup" style="display: none;">
                                    <label>Scheduled Date & Time *</label>
                                    <input type="datetime-local" name="scheduled_at" class="form-control"
                                        value="{{ old('scheduled_at') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4" id="recurringSection" style="display: none;">
                            <div class="col-md-6">
                                <h5>Recurring Options</h5>
                                <div class="form-group">
                                    <label>Frequency *</label>
                                    <select name="frequency" id="frequencySelect" class="form-control">
                                        <option value="daily" {{ old('frequency') == 'daily' ? 'selected' : '' }}>Daily
                                        </option>
                                        <option value="weekly" {{ old('frequency') == 'weekly' ? 'selected' : '' }}>Weekly
                                        </option>
                                        <option value="monthly" {{ old('frequency') == 'monthly' ? 'selected' : '' }}>
                                            Monthly</option>
                                    </select>
                                </div>

                                <div class="form-group" id="weeklyDayGroup" style="display: none;">
                                    <label>Day of Week *</label>
                                    <select name="recurring_day_weekly" class="form-control">
                                        <option value="1" {{ old('recurring_day_weekly') == '1' ? 'selected' : '' }}>
                                            Monday</option>
                                        <option value="2" {{ old('recurring_day_weekly') == '2' ? 'selected' : '' }}>
                                            Tuesday</option>
                                        <option value="3" {{ old('recurring_day_weekly') == '3' ? 'selected' : '' }}>
                                            Wednesday</option>
                                        <option value="4" {{ old('recurring_day_weekly') == '4' ? 'selected' : '' }}>
                                            Thursday</option>
                                        <option value="5" {{ old('recurring_day_weekly') == '5' ? 'selected' : '' }}>
                                            Friday</option>
                                        <option value="6" {{ old('recurring_day_weekly') == '6' ? 'selected' : '' }}>
                                            Saturday</option>
                                        <option value="7" {{ old('recurring_day_weekly') == '7' ? 'selected' : '' }}>
                                            Sunday</option>
                                    </select>
                                </div>

                                <div class="form-group" id="monthlyDayGroup" style="display: none;">
                                    <label>Day of Month (1-31) *</label>
                                    <select name="recurring_day_monthly" class="form-control">
                                        @for ($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('recurring_day_monthly') == $i ? 'selected' : '' }}>
                                                {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Time of Day *</label>
                                    <input type="time" name="recurring_time" class="form-control"
                                        value="{{ old('recurring_time') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('admin.push_notifications.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_js')
    <script>
        $(document).ready(function() {
            function toggleScheduleType() {
                var isRecurring = $('input[name="is_recurring"]:checked').val();
                if (isRecurring === '1') {
                    $('#oneTimeSection').hide();
                    $('#recurringSection').show();
                } else {
                    $('#oneTimeSection').show();
                    $('#recurringSection').hide();
                }
            }

            function toggleSendType() {
                var sendType = $('input[name="send_type"]:checked').val();
                if (sendType === 'scheduled') {
                    $('#scheduledAtGroup').show();
                } else {
                    $('#scheduledAtGroup').hide();
                }
            }

            function toggleFrequencyOptions() {
                var freq = $('#frequencySelect').val();
                if (freq === 'weekly') {
                    $('#weeklyDayGroup').show();
                    $('#monthlyDayGroup').hide();
                } else if (freq === 'monthly') {
                    $('#weeklyDayGroup').hide();
                    $('#monthlyDayGroup').show();
                } else {
                    // daily
                    $('#weeklyDayGroup').hide();
                    $('#monthlyDayGroup').hide();
                }
            }

            $('input[name="is_recurring"]').change(toggleScheduleType);
            $('input[name="send_type"]').change(toggleSendType);
            $('#frequencySelect').change(toggleFrequencyOptions);

            // Initial setup on page load
            toggleScheduleType();
            toggleSendType();
            toggleFrequencyOptions();
        });
    </script>
@endsection

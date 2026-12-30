<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PushNotification;
use App\Models\User;
use App\Jobs\SendPushNotificationJob;
use Illuminate\Support\Facades\Storage;

class PushNotificationController extends Controller
{
    public function index()
    {
        $main_module = 'PushNotifications';
        $notifications = PushNotification::orderBy('id', 'desc')->paginate(10);
        
        $totalUsers = User::count();
        $tokenUsers = User::whereNotNull('firebase_id')->where('firebase_id', '!=', '')->count();

        $credentialsPath = base_path(env('FIREBASE_CREDENTIALS', 'storage/app/firebase-service-account.json'));
        $firebaseConfigured = file_exists($credentialsPath);

        return view('admin.push_notifications.index', compact('notifications', 'main_module', 'totalUsers', 'tokenUsers', 'firebaseConfigured'));
    }

    public function create()
    {
        $main_module = 'PushNotifications';
        return view('admin.push_notifications.create', compact('main_module'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'link' => 'nullable|url|max:2000',
            'target_type' => 'nullable|in:topic,all_tokens',
            'topic_name' => 'nullable|string|max:100',
            'is_recurring' => 'required|in:0,1',
            
            // One-time validation
            'send_type' => 'required_if:is_recurring,0|in:now,scheduled',
            'scheduled_at' => 'required_if:send_type,scheduled|nullable|date|after:now',
            
            // Recurring validation
            'frequency' => 'required_if:is_recurring,1|in:daily,weekly,monthly',
            'recurring_time' => 'required_if:is_recurring,1|nullable|date_format:H:i',
            'recurring_day_weekly' => 'required_if:frequency,weekly|nullable|integer|between:1,7',
            'recurring_day_monthly' => 'required_if:frequency,monthly|nullable|integer|between:1,31',
        ]);

        $data = $request->except(['image', '_token', 'recurring_day_weekly', 'recurring_day_monthly']);

        $data['target_type'] = $request->input('target_type', 'topic');
        $data['topic_name'] = $request->filled('topic_name') ? trim($request->input('topic_name')) : 'all_users';
        $data['link'] = $request->filled('link') ? trim($request->input('link')) : null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/push_notifications', $imageName);
            $data['image'] = $imageName;
        }

        if ($data['is_recurring'] == '1') {
            $data['send_type'] = 'scheduled';
            $data['status'] = 'pending';
            
            if ($data['frequency'] === 'weekly') {
                $data['recurring_day'] = (int) $request->recurring_day_weekly;
            } elseif ($data['frequency'] === 'monthly') {
                $data['recurring_day'] = (int) $request->recurring_day_monthly;
            }

            // Compute first run time
            $time = $data['recurring_time'];
            $firstRun = \Carbon\Carbon::parse(now()->format('Y-m-d') . ' ' . $time);

            if ($data['frequency'] === 'daily') {
                if ($firstRun <= now()) {
                    $firstRun->addDay();
                }
            } elseif ($data['frequency'] === 'weekly') {
                $dayMap = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
                $dayName = $dayMap[$data['recurring_day']];
                
                if (now()->format('N') == $data['recurring_day'] && $firstRun > now()) {
                    // today is the day and time hasn't passed
                } else {
                    $firstRun = \Carbon\Carbon::parse("next {$dayName} {$time}");
                }
            } elseif ($data['frequency'] === 'monthly') {
                $recurringDay = (int) $data['recurring_day'];
                $firstRun->day(min($recurringDay, $firstRun->daysInMonth));
                
                if ($firstRun <= now()) {
                    $firstRun->addMonthNoOverflow();
                    $firstRun->day(min($recurringDay, $firstRun->daysInMonth));
                }
            }

            $data['next_run_at'] = $firstRun;
            $data['scheduled_at'] = $firstRun; // store as base time
        } else {
            $data['frequency'] = 'one_time';
            if ($data['send_type'] === 'scheduled') {
                $data['next_run_at'] = $data['scheduled_at'];
                $data['status'] = 'pending';
            } else {
                $data['status'] = 'pending';
            }
        }

        $notification = PushNotification::create($data);

        if ($data['is_recurring'] == '0' && $data['send_type'] === 'now') {
            SendPushNotificationJob::dispatch($notification);
        }

        return redirect()->route('admin.push_notifications.index')->with('success', 'Push notification created successfully.');
    }

    public function show($id)
    {
        $main_module = 'PushNotifications';
        $notification = PushNotification::findOrFail($id);
        return view('admin.push_notifications.show', compact('notification', 'main_module'));
    }

    public function destroy($id)
    {
        $notification = PushNotification::findOrFail($id);
        
        if (in_array($notification->status, ['pending', 'failed'])) {
            $notification->update(['status' => 'cancelled']);
            return redirect()->route('admin.push_notifications.index')->with('success', 'Push notification cancelled.');
        }

        return redirect()->route('admin.push_notifications.index')->with('error', 'Only pending or failed notifications can be cancelled.');
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Reminder;
use App\Models\Proposal;
use App\Http\Requests\ReminderRequest;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        $user_id = Auth::id() ?: 1;

        $query = Reminder::where('user_id', $user_id)->with('proposal:id,client_name');

        if ($request->filled('search')) {
            $query->where('client_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('is_overdue')) {
            if ($request->is_overdue == '1' || $request->is_overdue === 'true') {
                $query->where('status', 'pending')->whereDate('due_date', '<', now()->startOfDay());
            } else {
                $query->where(function ($q) {
                    $q->where('status', 'completed')
                        ->orWhereDate('due_date', '>=', now()->startOfDay());
                });
            }
        }

        // Filter for due today
        if ($request->filled('due_today')) {
            if ($request->due_today == '1' || $request->due_today === 'true') {
                $query->where('status', 'pending')->whereDate('due_date', '=', now()->startOfDay());
            }
        }

        // Date range filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('due_date', '>=', $request->start_date)
                ->whereDate('due_date', '<=', $request->end_date);
        }

        $sortField = $request->filled('sort') ? $request->sort : 'due_date';
        $sortOrder = $request->filled('order') ? $request->order : 'ASC';
        $query->orderBy($sortField, $sortOrder);

        $summary = [
            'total' => Reminder::where('user_id', $user_id)->count(),
            'pending' => Reminder::where('user_id', $user_id)->where('status', 'pending')->count(),
            'completed' => Reminder::where('user_id', $user_id)->where('status', 'completed')->count(),
            'overdue' => Reminder::where('user_id', $user_id)->where('status', 'pending')->whereDate('due_date', '<', now()->startOfDay())->count(),
            'due_today' => Reminder::where('user_id', $user_id)->where('status', 'pending')->whereDate('due_date', '=', now()->startOfDay())->count(),
        ];

        $paginated = $query->paginate(config('custom_config.api_pagination', 15));

        return $this->sendPostSuccessResponse([
            'summary' => $summary,
            'reminders' => $paginated
        ]);
    }

    public function counts()
    {
        $user_id = Auth::id() ?: 1;

        $summary = [
            'total' => Reminder::where('user_id', $user_id)->count(),
            'pending' => Reminder::where('user_id', $user_id)->where('status', 'pending')->count(),
            'completed' => Reminder::where('user_id', $user_id)->where('status', 'completed')->count(),
            'overdue' => Reminder::where('user_id', $user_id)->where('status', 'pending')->whereDate('due_date', '<', now()->startOfDay())->count(),
            'due_today' => Reminder::where('user_id', $user_id)->where('status', 'pending')->whereDate('due_date', '=', now()->startOfDay())->count(),
        ];

        return $this->sendPostSuccessResponse([
            'counts' => $summary
        ]);
    }

    public function store(ReminderRequest $request)
    {
        $user_id = Auth::id() ?: 1;
        $client_name = $request->client_name;

        if ($request->filled('proposal_id')) {
            $proposal = Proposal::find($request->proposal_id);
            if ($proposal && $proposal->client_name) {
                $client_name = $proposal->client_name;
            }
        }

        $reminder = Reminder::create([
            'user_id' => $user_id,
            'proposal_id' => $request->proposal_id,
            'client_name' => $client_name,
            'reminder_content' => $request->reminder_content,
            'due_date' => $request->due_date,
            'status' => 'pending'
        ]);

        return $this->sendPostSuccessResponse([
            'message' => 'Reminder created successfully',
            'reminder' => $reminder
        ]);
    }

    public function update(ReminderRequest $request, $id)
    {
        $user_id = Auth::id() ?: 1;
        $reminder = Reminder::where('user_id', $user_id)->where('id', $id)->first();

        if (!$reminder) {
            return $this->sendErrorResponse(['message' => 'Reminder not found']);
        }

        $client_name = $request->filled('client_name') ? $request->client_name : $reminder->client_name;

        if ($request->filled('proposal_id') && $request->proposal_id != $reminder->proposal_id) {
            $proposal = Proposal::find($request->proposal_id);
            if ($proposal && $proposal->client_name) {
                $client_name = $proposal->client_name;
            }
        }

        $reminder->update([
            'proposal_id' => $request->filled('proposal_id') ? $request->proposal_id : $reminder->proposal_id,
            'client_name' => $client_name,
            'reminder_content' => $request->filled('reminder_content') ? $request->reminder_content : $reminder->reminder_content,
            'due_date' => $request->filled('due_date') ? $request->due_date : $reminder->due_date,
            'status' => $request->filled('status') ? $request->status : $reminder->status,
        ]);

        return $this->sendPostSuccessResponse([
            'message' => 'Reminder updated successfully',
            'reminder' => $reminder
        ]);
    }

    public function changeStatus(Request $request, $id)
    {
        $user_id = Auth::id() ?: 1;
        $reminder = Reminder::where('user_id', $user_id)->where('id', $id)->first();

        if (!$reminder) {
            return $this->sendErrorResponse(['message' => 'Reminder not found']);
        }

        $newStatus = $request->status === 'completed' ? 'completed' : 'pending';
        $reminder->update(['status' => $newStatus]);

        return $this->sendPostSuccessResponse([
            'message' => 'Reminder status updated successfully',
            'reminder' => $reminder
        ]);
    }

    public function destroy($id)
    {
        $user_id = Auth::id() ?: 1;
        $reminder = Reminder::where('user_id', $user_id)->where('id', $id)->first();

        if (!$reminder) {
            return $this->sendErrorResponse(['message' => 'Reminder not found']);
        }

        $reminder->delete();

        return $this->sendPostSuccessResponse([
            'message' => 'Reminder deleted successfully'
        ]);
    }
}

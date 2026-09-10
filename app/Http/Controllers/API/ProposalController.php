<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Http\Requests\ProposalRequest;
use App\Models\Proposal;
use App\Models\AuditLog;
use App\Models\ProposalStatus;
use App\Models\ProposalMember;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function __construct()
    {
        $this->main_module = 'Proposals';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function query()
    {
        $query = Proposal::select($this->getTableColumn());
        return $query;
    }
    public function index(Request $request, $id)
    {
        $user_id = Auth::id() ?: $id; // Prefer Auth::id()

        $query = Proposal::with(['proposalStatus', 'members'])->where('user_id', $user_id);

        if ($request->filled('search')) {
            $query->where('client_name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status_id')) {
            $statusIds = is_array($request->status_id) ? $request->status_id : explode(',', $request->status_id);
            $query->whereIn('proposal_status_id', $statusIds);
        }
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }
        if ($request->filled('plan_variant_id')) {
            $query->where('plan_variant_id', $request->plan_variant_id);
        }
        if ($request->filled('plan_year')) {
            $planYears = is_array($request->plan_year) ? $request->plan_year : explode(',', $request->plan_year);
            $query->whereIn('plan_year', $planYears);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('date', '>=', $request->start_date)
                ->whereDate('date', '<=', $request->end_date);
        }
        if ($request->filled('sum_insured_from') && $request->filled('sum_insured_to')) {
            if ($request->sum_insured_to == '-1') {
                $query->where(function ($q) use ($request) {
                    $q->where('sum_insured', '>=', $request->sum_insured_from)
                        ->orWhere('sum_insured', -1);
                });
            } else {
                $query->whereBetween('sum_insured', [$request->sum_insured_from, $request->sum_insured_to]);
            }
        }
        if ($request->filled('min_age') && $request->filled('max_age')) {
            $query->whereHas('members', function ($q) use ($request) {
                $q->whereBetween('age', [$request->min_age, $request->max_age]);
            });
        }

        // Eager load reminders if requested
        if ($request->filled('with_reminders') && ($request->with_reminders == '1' || $request->with_reminders === 'true')) {
            $query->with('reminders');
        }

        $sortField = $request->filled('sort') ? $request->sort : 'id';
        $sortOrder = $request->filled('order') ? $request->order : 'DESC';
        $query->orderBy($sortField, $sortOrder);

        // Fetch dynamic status IDs for counts
        $statusSentId = ProposalStatus::where('status', 'PROPOSAL SENT')->value('id');
        $statusConvertedId = ProposalStatus::where('status', 'CONVERTED')->value('id');
        $statusRejectedId = ProposalStatus::where('status', 'REJECTED BY CO.')->value('id');

        $counts = [
            'total' => Proposal::where('user_id', $user_id)->count(),
            'sent' => Proposal::where('user_id', $user_id)->where('proposal_status_id', $statusSentId)->count(),
            'converted' => Proposal::where('user_id', $user_id)->where('proposal_status_id', $statusConvertedId)->count(),
            'rejected' => Proposal::where('user_id', $user_id)->where('proposal_status_id', $statusRejectedId)->count(),
        ];

        $paginated = $query->paginate(config('custom_config.api_pagination', 15));

        $responseData = $paginated->toArray();
        $responseData['counts'] = $counts; // The newly added counts as extra things

        return response()->json([
            'status' => 'success',
            'message' => 'Proposal List',
            'data' => $responseData
        ], 200);
    }
    public function store(ProposalRequest $request)
    {
        $defaultStatus = ProposalStatus::where('status', 'PROPOSAL SENT')->first();
        $defaultStatusId = $defaultStatus ? $defaultStatus->id : 1;

        $plan_id = $request->plan_id;
        $plan_variant_id = $request->plan_variant_id;
        $plan_name = $request->plan_name;
        $plan_variant = $request->plan_variant;

        if ($plan_id) {
            $plan = \App\Models\Plan::find($plan_id);
            if ($plan) $plan_name = $plan->name;
        } elseif ($plan_name) {
            $plan = \App\Models\Plan::firstOrCreate(['name' => trim($plan_name)]);
            $plan_id = $plan->id;
        }

        if ($plan_variant_id) {
            $variant = \App\Models\PlanVariant::find($plan_variant_id);
            if ($variant) $plan_variant = $variant->name;
        } elseif ($plan_variant && isset($plan)) {
            $variant = \App\Models\PlanVariant::firstOrCreate([
                'plan_id' => $plan->id,
                'name' => trim($plan_variant)
            ]);
            $plan_variant_id = $variant->id;
        }

        $proposalValues = [
            'user_id' => $request->user_id,
            'client_name' => $request->client_name,
            'mobile' => $request->mobile,
            'date' => $request->date,
            'time' => $request->time,
            'plan_name' => $plan_name,
            'plan_year' => $request->plan_year,
            'plan_variant' => $plan_variant,
            'plan_id' => $plan_id,
            'plan_variant_id' => $plan_variant_id,
            'zone' => $request->zone,
            'family_size' => $request->family_size,
            'highest_age' => $request->highest_age,
            'sum_insured' => $request->sum_insured,
            'premium_amount' => $request->premium_amount,
            'payment_option' => $request->payment_option,
            'bnpl_vendor' => $request->bnpl_vendor,
            'proposal_status_id' => $request->proposal_status_id ?? $defaultStatusId,
            //'created_by' => Auth::user()->id,
        ];

        $proposal = Proposal::create($proposalValues);

        if ($request->has('member_ages') && is_array($request->member_ages)) {
            foreach ($request->member_ages as $member) {
                $proposal->members()->create([
                    'relation' => $member['relation'] ?? null,
                    'age' => $member['age'] ?? null
                ]);
            }
        }

        $newData = $proposalValues;
        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => '1', //Auth::user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'Proposal newly added.',
            'old_data' => '',
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);

        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_proposal_added'),
            'proposalId' => $proposal->id,
        ));
    }
    // public function destroy(Request $request, $id)
    // {
    //     //$user = Auth::user();

    //     $proposal = Proposal::where('id', '=', $id)->where('deleted_at', NULL)->first();

    //     if ($proposal) {
    //         $proposalDestroy = Proposal::destroy($id);       

    //         //Proposal::withTrashed()->find($id)->update(['deleted_by' => $user->id]);

    //         $oldData =  [
    //             'user_id' => $proposal->user_id,
    //             'client_name' => $proposal->client_name,
    //             'mobile' => $proposal->mobile,
    //             'date' => $proposal->date,
    //             'time'=>$proposal->time,
    //             'plan_name'=>$proposal->plan_name,
    //             'plan_year'=>$proposal->plan_year,
    //             //'created_by' => Auth::user()->id,
    //         ];
    //         $oldDataArr = json_encode($oldData);

    //         //AUDIT LOG  ENTRY FOR ACTIONS
    //         $auditInfo = [
    //             'user_id' => '1',
    //             'timestamp' => Carbon::now(),
    //             'ip_address' => ip2long(\Request::ip()),
    //             'action' => 'Delete',
    //             'module' => $this->main_module,
    //             'message' => 'Proposal been deleted by administrator',
    //             'old_data' => $oldDataArr,
    //             'new_data' => '',
    //             'other_info' => '',
    //         ];

    //         AuditLog::create($auditInfo);
    //         // SUCCESS RESPONSE
    //         return $this->sendPostSuccessResponse(array(
    //             'message' => trans('custom.succ_proposal_deleted'),
    //             'entryAgeId' => $id,
    //         ));
    //     } else {
    //         return $this->sendErrorResponse(array('message' => trans('custom.error_proposal_not_exists')));
    //     }
    // }
    public function fullListProposalStatus()
    {
        $query = ProposalStatus::where('is_active', 'yes')->get();
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr, array(
                'id' => $value->id,
                'status' => $value->status,
                'is_active' => $value->is_active,
                'created_by' => $value->created_by,
                'created_at' => $value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
    }
    public function changeProposalstatus(Request $request)
    {
        $oldProposalStatus = Proposal::where('id', '=', $request->proposal_id)->first();

        if (!$oldProposalStatus) {
            return $this->sendErrorResponse(array('message' => 'Proposal does not exists'));
        }
        $oldData =  [
            'id' => $oldProposalStatus->id,
            'proposal_status_id' => $oldProposalStatus->proposal_status_id,
            'updated_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $proposalValue = [
            'proposal_status_id' => $request->status_id ? $request->status_id : $oldProposalStatus->proposal_status_id,
            'updated_by' => Auth::user()->id,
        ];

        Proposal::where('id', '=', $request->proposal_id)->update($proposalValue);

        $newData =  [
            'proposal_status_id' => $request->status_id ? $request->status_id : $oldProposalStatus->proposal_status_id,
            'updated_by' => Auth::user()->id,
        ];

        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Proposal status been updated.',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => 'Proposal status has been changes',
            'proposalId' => $request->proposal_id,
        ));
    }
    public function getTableColumn()
    {
        return array(
            "id" => "id",
            "user_id" => "user_id",
            'client_name' => 'client_name',
            'mobile' => 'mobile',
            'proposal_status_id' => 'proposal_status_id',
            'date' => 'date',
            'time' => 'time',
            'plan_name' => 'plan_name',
            'plan_year' => 'plan_year',
            'created_by' => 'created_by',
            'created_at' => 'created_at'
        );
    }
}

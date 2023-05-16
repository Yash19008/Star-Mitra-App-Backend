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
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function __construct(){
        $this->main_module = 'Proposals';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function query()
    {
        $query = Proposal::select($this->getTableColumn());
        return $query;
    }
    public function index($id){
        $searchSortService = new SearchSortService();
        $query = $this->query()->where('user_id',$id)->orderBy('client_name','ASC');
        $tablesColumns = $this->getTableColumn();
        $query = $searchSortService->search($query, $tablesColumns, \Request::get('search'));
        $query = $searchSortService->sort($query, $tablesColumns, \Request::get('sort'), 'client_name');
        $query = $query->paginate(config('custom_config.api_pagination'));
        return $this->success('Proposal List', $query, 200);
    }
    public function store(ProposalRequest $request)
    {
        $proposalValues = [
            'user_id' => $request->user_id,
            'client_name' => $request->client_name,
            'mobile' => $request->mobile,
            'date' => $request->date,
            'time'=>$request->time,
            'plan_name'=>$request->plan_name,
            'plan_year'=>$request->plan_year,
            'proposal_status_id'=>$request->proposal_status_id,
            //'created_by' => Auth::user()->id,
        ];
        
        $proposal = Proposal::create($proposalValues);

        $newData = [
            'user_id' => $request->user_id,
            'client_name' => $request->client_name,
            'mobile' => $request->mobile,
            'date' => $request->date,
            'time'=>$request->time,
            'plan_name'=>$request->plan_name,
            'plan_year'=>$request->plan_year,
            'proposal_status_id'=>$request->proposal_status_id,
            //'created_by' => Auth::user()->id,
        ];
        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => '1',//Auth::user()->id,
            'timestamp' => $this->currentDateTime ,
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
    public function fullListProposalStatus(){
        $query = ProposalStatus::where('is_active','yes')->get();
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'status'=>$value->status,
                'is_active'=>$value->is_active,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
    }
    public function changeProposalstatus(Request $request){
        $oldProposalStatus = Proposal::where('id', '=', $request->proposal_id)->first();
      
        if (!$oldProposalStatus) {
            return $this->sendErrorResponse(array('message' => 'Proposal does not exists'));
        }
        $oldData =  [
            'id'=>$oldProposalStatus->id,
            'proposal_status_id'=>$oldProposalStatus->proposal_status_id,
            'updated_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $proposalValue = [
            'proposal_status_id'=>$request->status_id ? $request->status_id : $oldProposalStatus->proposal_status_id,
            'updated_by' => Auth::user()->id,
        ];
        
        Proposal::where('id', '=', $request->proposal_id)->update($proposalValue);

        $newData =  [
            'proposal_status_id'=>$request->proposal_status_id ? $request->proposal_status_id : $oldProposalStatus->proposal_status_id,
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
        return array("id"=>"id","user_id" => "user_id",'client_name'=>'client_name',
        'mobile'=>'mobile','proposal_status_id'=>'proposal_status_id','date'=>'date','time'=>'time','plan_name'=>'plan_name','plan_year'=>'plan_year','created_by'=>'created_by','created_at'=>'created_at');
    }
}

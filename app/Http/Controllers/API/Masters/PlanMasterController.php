<?php

namespace App\Http\Controllers\API\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Carbon\Carbon;
use Validator;
use App\Models\PlanMaster;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use App\Http\Requests\Masters\PlanRequest;
use Illuminate\Support\Facades\Auth;

class PlanMasterController extends Controller
{
    public function __construct(){
        $this->main_module = 'Plan Master';
    }
    public function query()
    {
        $query = PlanMaster::select($this->getTableColumn());
        return $query;
    }
    public function index(){
        $searchSortService = new SearchSortService();
        $query = $this->query()->orderBy('plan_name','ASC');
        $tablesColumns = $this->getTableColumn();
        $query = $searchSortService->search($query, $tablesColumns, \Request::get('search'));
        $query = $searchSortService->sort($query, $tablesColumns, \Request::get('sort'), 'plan_name');
        $query = $query->paginate(config('custom_config.api_pagination'));
        return $this->success('Plan List', $query, 200);
    }
    public function show($id)
    {
        try {
            $plan = PlanMaster::findOrFail($id);
            return $this->success('Plan Details', $plan, 200);
        } catch (\Exception $e) {
            return $this->failure('Opps! Plan not found', null, 404);
        }
    }
    public function store(PlanRequest $request)
    {
        $planValues = [
            'plan_name' => $request->plan_name,
            'slug' => $request->slug,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active,
            'created_by' => Auth::user()->id,
        ];
        
        $plan = PlanMaster::create($planValues);

        $newData = [
            'plan_name' => $request->plan_name,
            'slug' => $request->slug,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active ? $request->is_active : 1,
            'created_by' => Auth::user()->id,
        ];
        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::user()->id,
            'timestamp' => Carbon::now(),
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'Plan newly added by administrator.',
            'old_data' => '',
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);

        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_plan_added'),
            'planId' => $plan->id,
        ));
    }
    public function update(PlanRequest $request, $id){
        $oldPlan = PlanMaster::where('id', '=', $id)->first();
        if (!$oldPlan) {
            return $this->sendErrorResponse(array('message' => trans('custom.error_plan_not_exists')));
        }
        $oldData =  [
            'plan_name' => $oldPlan->plan_name,
            'slug' => $oldPlan->slug,
            'description' => $oldPlan->description ? $oldPlan->description : NULL,
            'is_active' => $oldPlan->is_active,
            'updated_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $planValues = [
            'plan_name' => $request->plan_name ? $request->plan_name : null,
            'slug' => $request->slug ? $request->slug : null ,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active,
            'updated_by' => Auth::user()->id,
        ];
        
        PlanMaster::where('id', '=', $id)->update($planValues);

        $newData =  [
            'plan_name' => $request->plan_name ? $request->plan_name : null,
            'slug' => $request->slug ? $request->slug : null ,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active,
            'created_by' => Auth::user()->id,
        ];

        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::user()->id,
            'timestamp' => Carbon::now(),
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Plan hase been updated by administrator',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_plan_updated'),
            'planId' => $id,
        ));
    }
    public function destroy(Request $request, $id)
    {
        $user = JWTAuth::parseToken()->toUser();

        $plan = PlanMaster::where('id', '=', $id)->where('deleted_at', NULL)->first();

        if ($plan) {
            $planDestroy = PlanMaster::destroy($id);       
            PlanMaster::withTrashed()->find($id)->update(['deleted_by' => $user->id]);

            $oldData =  [
                'plan_name' => $plan->plan_name ? $plan->plan_name : null,
                'slug' => $plan->slug ? $plan->slug : null ,
                'description' => $plan->description ? $plan->description : NULL,
                'is_active' => $plan->is_active,
                'created_by' => Auth::user()->id,
            ];
            $oldDataArr = json_encode($oldData);

            //AUDIT LOG  ENTRY FOR ACTIONS
            $auditInfo = [
                'user_id' => Auth::user()->id,
                'timestamp' => Carbon::now(),
                'ip_address' => ip2long(\Request::ip()),
                'action' => 'Delete',
                'module' => $this->main_module,
                'message' => 'Plan hase been deleted by administrator',
                'old_data' => $oldDataArr,
                'new_data' => '',
                'other_info' => '',
            ];

            AuditLog::create($auditInfo);
            // SUCCESS RESPONSE
            return $this->sendPostSuccessResponse(array(
                'message' => trans('custom.succ_plan_deleted'),
                'planId' => $id,
            ));
        } else {
            return $this->sendErrorResponse(array('message' => trans('custom.error_plan_not_exists')));
        }
    }
    public function all() {
        $query = $this->query();
        $query = $query->where('is_active', '1')->get();
        return $this->success('Plan List', $query, 200);
    }
    public function getTableColumn()
    {
        return array("plan_name" => "plan_name",'slug'=>'slug','description'=>'description',"is_active" => "is_active",'created_at'=>'created_at','created_by'=>'created_by');
    }
}

<?php

namespace App\Http\Controllers\API\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Carbon\Carbon;
use Validator;
use App\Models\EntryAgeMaster;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use App\Http\Requests\Masters\EntryAgeRequest;
use App\Traits\PlanTrait;
use Illuminate\Support\Facades\Auth;

class EntryAgeMasterController extends Controller
{
    use PlanTrait;
    public function __construct(){
        $this->main_module = 'Entry Age Master';
    }
    public function query()
    {
        $query = EntryAgeMaster::select($this->getTableColumn());
        return $query;
    }
    public function index(){
        $searchSortService = new SearchSortService();
        $query = $this->query()->orderBy('plan_name','ASC');
        $tablesColumns = $this->getTableColumn();
        $query = $searchSortService->search($query, $tablesColumns, \Request::get('search'));
        $query = $searchSortService->sort($query, $tablesColumns, \Request::get('sort'), 'plan_name');
        $query = $query->paginate(config('custom_config.api_pagination'));
        return $this->success('Entry Age List', $query, 200);
    }
    public function show($id)
    {
        try {
            $entryAge = EntryAgeMaster::findOrFail($id);
            return $this->success('Entry Age Details', $entryAge, 200);
        } catch (\Exception $e) {
            return $this->failure('Opps! Entry Age not found', null, 404);
        }
    }
    public function store(EntryAgeRequest $request)
    {
        $entryAgeValues = [
            'plan_id' => $request->plan_id,
            'plan_name' => $this->planName($request->plan_id),
            'from_age' => $request->from_age,
            'from_unit' => $request->from_unit,
            'to_age'=>$request->to_age,
            'to_unit'=>$request->to_unit,
            'is_active'=>$request->is_active,
            'created_by' => Auth::user()->id,
        ];
        
        $entryAge = EntryAgeMaster::create($entryAgeValues);

        $newData = [
            'plan_id' => $request->plan_id,
            'plan_name' => $this->planName($request->plan_id),
            'from_age' => $request->from_age,
            'from_unit' => $request->from_unit,
            'to_age'=>$request->to_age,
            'to_unit'=>$request->to_unit,
            'is_active'=>$request->is_active,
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
            'message' => 'Entry age newly added by administrator.',
            'old_data' => '',
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);

        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_entry_age_added'),
            'entryAgeId' => $entryAge->id,
        ));
    }
    public function update(EntryAgeRequest $request, $id){
        $oldEntryAge = EntryAgeMaster::where('id', '=', $id)->first();
        if (!$oldEntryAge) {
            return $this->sendErrorResponse(array('message' => trans('custom.error_entry_age_not_exists')));
        }
        $oldData =  [
            'plan_id' => $oldEntryAge->plan_id,
            'plan_name' => $oldEntryAge->plan_name,
            'from_age' => $oldEntryAge->from_age,
            'from_unit'=>$oldEntryAge->from_unit,
            'to_age'=>$oldEntryAge->to_age,
            'to_unit'=>$oldEntryAge->to_unit,
            'is_active' => $oldEntryAge->is_active,
            'created_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $entryAgeValues = [
            'plan_id' => $request->plan_id,
            'plan_name' => $this->planName($request->plan_id),
            'from_age' => $request->from_age,
            'from_unit'=>$request->from_unit,
            'to_age'=>$request->to_age,
            'to_unit'=>$request->to_unit,
            'is_active' => $request->is_active,
            'updated_by' => Auth::user()->id,
        ];
        
        EntryAgeMaster::where('id', '=', $id)->update($entryAgeValues);

        $newData =  [
            'plan_id' => $request->plan_id,
            'plan_name' => $this->planName($request->plan_id),
            'from_age' => $request->from_age,
            'from_unit'=>$request->from_unit,
            'to_age'=>$request->to_age,
            'to_unit'=>$request->to_unit,
            'is_active' => $request->is_active,
            'updated_by' => Auth::user()->id,
        ];

        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::user()->id,
            'timestamp' => Carbon::now(),
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Entry age hase been updated by administrator',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_entry_age_updated'),
            'entryAgeId' => $id,
        ));
    }
    public function destroy(Request $request, $id)
    {
        $user = JWTAuth::parseToken()->toUser();

        $entryAge = EntryAgeMaster::where('id', '=', $id)->where('deleted_at', NULL)->first();

        if ($entryAge) {
            $entryAgeDestroy = EntryAgeMaster::destroy($id);       
            
            EntryAgeMaster::withTrashed()->find($id)->update(['deleted_by' => $user->id]);

            $oldData =  [
                'plan_id' => $entryAge->plan_id,
                'plan_name' => $entryAge->plan_name,
                'from_age' => $entryAge->from_age,
                'from_unit'=>$entryAge->from_unit,
                'to_age'=>$entryAge->to_age,
                'to_unit'=>$entryAge->to_unit,
                'is_active' => $entryAge->is_active,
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
                'message' => 'Entry Age hase been deleted by administrator',
                'old_data' => $oldDataArr,
                'new_data' => '',
                'other_info' => '',
            ];

            AuditLog::create($auditInfo);
            // SUCCESS RESPONSE
            return $this->sendPostSuccessResponse(array(
                'message' => trans('custom.succ_entry_age_deleted'),
                'entryAgeId' => $id,
            ));
        } else {
            return $this->sendErrorResponse(array('message' => trans('custom.error_entry_age_not_exists')));
        }
    }
    public function all() {
        $query = $this->query();
        $query = $query->where('is_active', '1')->get();
        return $this->success('Entry Age List', $query, 200);
    }
    public function getTableColumn()
    {
        return array("plan_id" => "plan_id",'plan_name'=>'plan_name','from_age'=>'from_age',"from_unit" => "from_unit",'to_age'=>'to_age','to_unit'=>'to_unit','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}

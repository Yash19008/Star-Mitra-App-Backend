<?php

namespace App\Http\Controllers\API\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Carbon\Carbon;
use Validator;
use App\Models\SumAssuredMaster;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use App\Http\Requests\Masters\SumAssuredRequest;
use Illuminate\Support\Facades\Auth;

class SumAssuredMasterController extends Controller
{
    public function __construct(){
        $this->main_module = 'Sum Assured Master';
    }
    public function query()
    {
        $query = SumAssuredMaster::select($this->getTableColumn());
        return $query;
    }
    public function index(){
        $searchSortService = new SearchSortService();
        $query = $this->query()->orderBy('sum_assured','ASC');
        $tablesColumns = $this->getTableColumn();
        $query = $searchSortService->search($query, $tablesColumns, \Request::get('search'));
        $query = $searchSortService->sort($query, $tablesColumns, \Request::get('sort'), 'sum_assured');
        $query = $query->paginate(config('custom_config.api_pagination'));
        return $this->success('Sum Assured List', $query, 200);
    }
    public function show($id)
    {
        try {
            $sumAssured = SumAssuredMaster::findOrFail($id);
            return $this->success('SumAssured Details', $sumAssured, 200);
        } catch (\Exception $e) {
            return $this->failure('Opps! SumAssured not found', null, 404);
        }
    }
    public function store(SumAssuredRequest $request)
    {
        $sumAssuredValues = [
            'sum_assured' => $request->sum_assured,
            'slug' => $request->slug,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active,
            'created_by' => Auth::user()->id,
        ];
        
        $sumAssured = SumAssuredMaster::create($sumAssuredValues);

        $newData = [
            'sum_assured' => $request->sum_assured,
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
            'message' => 'Sum Assured newly added by administrator.',
            'old_data' => '',
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);

        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_sum_assured_added'),
            'sumAssuredId' => $sumAssured->id,
        ));
    }
    public function update(SumAssuredRequest $request, $id){
        $oldSumAssured = SumAssuredMaster::where('id', '=', $id)->first();
        if (!$oldSumAssured) {
            return $this->sendErrorResponse(array('message' => trans('custom.error_sum_not_exists')));
        }
        $oldData =  [
            'sum_assured' => $oldSumAssured->sum_assured,
            'slug' => $oldSumAssured->slug,
            'description' => $oldSumAssured->description ? $oldSumAssured->description : NULL,
            'is_active' => $oldSumAssured->is_active,
            'created_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $sumAssuredValues = [
            'sum_assured' => $request->sum_assured ? $request->sum_assured : null,
            'slug' => $request->slug ? $request->slug : null ,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active,
            'updated_by' => Auth::user()->id,
        ];
        
        SumAssuredMaster::where('id', '=', $id)->update($sumAssuredValues);

        $newData =  [
            'sum_assured' => $request->sum_assured ? $request->sum_assured : null,
            'slug' => $request->slug ? $request->slug : null ,
            'description' => $request->description ? $request->description : NULL,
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
            'message' => 'Sum assured hase been updated by administrator',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_sum_assured_updated'),
            'sumAssuredId' => $id,
        ));
    }
    public function destroy(Request $request, $id)
    {
        $user = JWTAuth::parseToken()->toUser();

        $sumAssured = SumAssuredMaster::where('id', '=', $id)->where('deleted_at', NULL)->first();

        if ($sumAssured) {
            $sumAssuredDestroy = SumAssuredMaster::destroy($id);       
            SumAssuredMaster::withTrashed()->find($id)->update(['deleted_by' => $user->id]);

            $oldData =  [
                'sum_assured' => $plan->sum_assured ? $plan->sum_assured : null,
                'slug' => $sumAssured->slug ? $sumAssured->slug : null ,
                'description' => $sumAssured->description ? $sumAssured->description : NULL,
                'is_active' => $sumAssured->is_active,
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
                'message' => 'Sum assured hase been deleted by administrator',
                'old_data' => $oldDataArr,
                'new_data' => '',
                'other_info' => '',
            ];

            AuditLog::create($auditInfo);
            // SUCCESS RESPONSE
            return $this->sendPostSuccessResponse(array(
                'message' => trans('custom.succ_sum_assured_deleted'),
                'planId' => $id,
            ));
        } else {
            return $this->sendErrorResponse(array('message' => trans('custom.error_sum_not_exists')));
        }
    }
    public function all() {
        $query = $this->query();
        $query = $query->where('is_active', '1')->get();
        return $this->success('Sum Assured List', $query, 200);
    }
    public function getTableColumn()
    {
        return array("sum_assured" => "sum_assured",'slug'=>'slug','description'=>'description',"is_active" => "is_active",'created_at'=>'created_at','created_by'=>'created_by');
    }
}

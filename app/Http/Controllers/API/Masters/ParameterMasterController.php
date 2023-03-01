<?php

namespace App\Http\Controllers\API\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Carbon\Carbon;
use Validator;
use App\Models\ParameterMaster;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use App\Http\Requests\Masters\ParameterRequest;
use Illuminate\Support\Facades\Auth;

class ParameterMasterController extends Controller
{
    public function __construct(){
        $this->main_module = 'Parameter Master';
    }
    public function query()
    {
        $query = ParameterMaster::select($this->getTableColumn());
        return $query;
    }
    public function index(){
        $searchSortService = new SearchSortService();
        $query = $this->query()->orderBy('parameter_name','ASC');
        $tablesColumns = $this->getTableColumn();
        $query = $searchSortService->search($query, $tablesColumns, \Request::get('search'));
        $query = $searchSortService->sort($query, $tablesColumns, \Request::get('sort'), 'parameter_name');
        $query = $query->paginate(config('custom_config.api_pagination'));
        return $this->success('Parameter List', $query, 200);
    }
    public function show($id)
    {
        try {
            $parameter = ParameterMaster::findOrFail($id);
            return $this->success('Parameter Details', $parameter, 200);
        } catch (\Exception $e) {
            return $this->failure('Opps! Parameter not found', null, 404);
        }
    }
    public function store(ParameterRequest $request)
    {
        $parameterValues = [
            'parameter_name' => $request->parameter_name,
            'slug' => $request->slug,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active,
            'created_by' => Auth::user()->id,
        ];
        
        $parameter = ParameterMaster::create($parameterValues);

        $newData = [
            'parameter_name' => $request->parameter_name,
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
            'message' => 'Parameter newly added by administrator.',
            'old_data' => '',
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);

        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_parameter_added'),
            'parameterId' => $parameter->id,
        ));
    }
    public function update(ParameterRequest $request, $id){
        $oldParameter = ParameterMaster::where('id', '=', $id)->first();
        if (!$oldParameter) {
            return $this->sendErrorResponse(array('message' => trans('custom.error_parameter_not_exists')));
        }
        $oldData =  [
            'parameter_name' => $oldParameter->parameter_name,
            'slug' => $oldParameter->slug,
            'description' => $oldParameter->description ? $oldParameter->description : NULL,
            'is_active' => $oldParameter->is_active,
            'created_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $parameterValues = [
            'parameter_name' => $request->parameter_name ? $request->parameter_name : null,
            'slug' => $request->slug ? $request->slug : null ,
            'description' => $request->description ? $request->description : NULL,
            'is_active' => $request->is_active,
            'updated_by' => Auth::user()->id,
        ];
        
        ParameterMaster::where('id', '=', $id)->update($parameterValues);

        $newData =  [
            'parameter_name' => $request->parameter_name ? $request->parameter_name : null,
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
            'message' => 'Parameter hase been updated by administrator',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_parameter_updated'),
            'parameterId' => $id,
        ));
    }
    public function destroy(Request $request, $id)
    {
        $user = JWTAuth::parseToken()->toUser();

        $parameter = ParameterMaster::where('id', '=', $id)->where('deleted_at', NULL)->first();

        if ($parameter) {
            $parameterDestroy = ParameterMaster::destroy($id);       
            ParameterMaster::withTrashed()->find($id)->update(['deleted_by' => $user->id]);

            $oldData =  [
                'parameter_name' => $parameter->parameter_name ? $parameter->parameter_name : null,
                'slug' => $parameter->slug ? $parameter->slug : null ,
                'description' => $parameter->description ? $parameter->description : NULL,
                'is_active' => $parameter->is_active,
                'created_by' => Auth::user()->id,
            ];
            $oldDataArr = json_encode($oldData);

            //AUDIT LOG  ENTRY FOR ACTIONS
            $auditInfo = [
                'user_id' => Auth::user()->id,
                'timestamp' => $request->timestamp,
                'ip_address' => ip2long(\Request::ip()),
                'action' => 'Delete',
                'module' => $this->main_module,
                'message' => 'Parameter hase been deleted by administrator',
                'old_data' => $oldDataArr,
                'new_data' => '',
                'other_info' => '',
            ];

            AuditLog::create($auditInfo);
            // SUCCESS RESPONSE
            return $this->sendPostSuccessResponse(array(
                'message' => trans('custom.succ_parameter_deleted'),
                'parameterId' => $id,
            ));
        } else {
            return $this->sendErrorResponse(array('message' => trans('custom.error_parameter_not_exists')));
        }
    }
    public function all() {
        $query = $this->query();
        $query = $query->where('is_active', '1')->get();
        return $this->success('Parameter List', $query, 200);
    }
    public function getTableColumn()
    {
        return array("parameter_name" => "parameter_name",'slug'=>'slug','description'=>'description',"is_active" => "is_active",'created_at'=>'created_at','created_by'=>'created_by');
    }
}

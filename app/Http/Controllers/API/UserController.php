<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\SearchSortService;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(){
        $this->main_module = 'Customer';
    }
    public function query()
    {
        $query = User::select("*");
        return $query;
    }
    public function index(){
        $searchSortService = new SearchSortService();
        $query = $this->query()->orderBy('name','ASC');
        $tablesColumns = $this->getTableColumn();
        $query = $searchSortService->search($query, $tablesColumns, \Request::get('search'));
        $query = $searchSortService->sort($query, $tablesColumns, \Request::get('sort'), 'name');
        $query = $query->paginate(config('custom_config.api_pagination'));
        return $this->success('User List', $query, 200);
    }

    public function show($id)
    {
        try {
            $users = User::findOrFail($id);
            return $this->success('User Details', $users, 200);
        } catch (\Exception $e) {
            return $this->failure('Opps! User not found', null, 404);
        }
    }
    public function store(UserRequest $request)
    {  
        $userValues = [
            'name' => ($request->name != '') ? $request->name : NULL,
            'email' => $request->email ? $request->email : NULL,
            'password' => Hash::make($request->password),
            'session'=>Auth::user()->session,
            //'created_by'=>Auth::user()->id,
        ];

        $user = User::create($userValues);
        User::where('id','=',$user->id)->update(['session'=>$user->session]);
    
        $newData = [
            'name' => ($request->name != '') ? $request->name : NULL,
            'email' => $request->email ? $request->email : NULL,
            'password' => Hash::make($request->password),
            'session'=>Auth::user()->session,
           // 'created_by'=>Auth::user()->id,
        ];
        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::user()->id,
            'timestamp' => Carbon::now(),
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'User newly added by administrator.',
            'old_data' => '',
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);

        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_user_created'),
            'userId' => $user->id,
        ));
    }
    public function update(UserRequest $request, $id){
        $oldUser = User::where('id', '=', $id)->first();
        if (!$oldUser) {
            return $this->sendErrorResponse(array('message' => trans('custom.error_user_not_exists')));
        }
        $oldData =  [
            'name' => ($oldUser->name != '') ? $oldUser->name : NULL,
            'email' => $oldUser->email ? $oldUser->email : NULL,
            'password' => Hash::make($oldUser->password),
            'session'=>Auth::user()->session,
           // 'created_by'=>Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $userValues = [
            'name' => ($request->name != '') ? $request->name : $oldData->name,
            'email' => $request->email ? $request->email : $oldData->email,
           // 'password' => Hash::make($request->password),
            //'session'=>Auth::user()->session,
            //'updated_by'=> Auth::user()->id,
        ];
      
        User::where('id', '=', $id)->update($userValues);
        $newData = [
            'name' => ($request->name != '') ? $request->name : $oldData->name,
            'email' => $request->email ? $request->email : $oldData->email,
           // 'password' => Hash::make($request->password),
            //'session'=>Auth::user()->session,
            //'updated_by'=> Auth::user()->id,
        ];
        $newDataArr = json_encode($newData);
        $auditInfo =  [
            'user_id' => Auth::user()->id,
            'timestamp' => Carbon::now(),
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'User hase been updated by administrator',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_user_updated'),
            'userId' => $id,
        ));
    }
    public function search_customer($searchvalue = null)
    {
        $query =  User::select("*");
        if ($searchvalue != null) {
            $query->where(function ($innerQuery) use ($searchvalue) {
                $innerQuery = $innerQuery->orWhere('screen_name', 'LIKE', '%'.$searchvalue.'%');
            });
        }
        $query->limit(10);
        try {
            $result = $query->get();
            if ($result->count() == 0) {
                return $this->failure('Record not Found !!', [], 200);
            }
        } catch (\Exception $e) {
            return $this->failure('Something is Wrong !!', [], 500);
        }

        return $this->success('User List', $result, 200);
    }
    public function getTableColumn()
    {
        return array("name" => "name",'email'=>'email','password'=>'password', "session" => "session");
    }
    public function all() {
        $query = $this->query()->get();
        //$query = $query->where('is_active', '1')->get();
        return $this->success('User List', $query, 200);
    }
}

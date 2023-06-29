<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class RegisterController extends Controller
{
    public function index(RegisterRequest $request){

        $check_user = User::where('mobile_number','=',$request->mobile)
        ->where('is_active','=','yes')
        ->first();
        //echo '<pre>';print_r($request->email);echo '</pre>';exit();
        
        if($request->mobile != ''){
            if(!empty($check_user)){
                return response()->json(['msg'=>'Your account already exists with given mobile number.','code' => '0']);exit;
            }
        }
        //REMOVE PASSWORD AS SOON AS GET CODE FOR OTP SEND AND LOGIN RELATED
        $userValues = [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email ? $request->email : NULL,
            'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile ? $request->mobile : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $request->date_of_birth : NULL,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'address'=>$request->address ? $request->address : NULL,
            'city'=>$request->city,
            'state'=>$request->state,
            'pincode'=>$request->pincode,
            'gender'=>$request->gender,
            'created_at'=>Carbon::now(),
        ];
        //echo '<pre>';print_r($userValues);echo '</pre>';exit();
        
        $user = User::create($userValues);

        User::where('id','=',$user->id)->update(['session'=>$user->session]);

        $newData =[
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            'password' => $request->password ? Hash::make($request->password) : NULL,
            'mobile_number' => $request->mobile_number ? $request->mobile_number : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $request->date_of_birth : NULL,
            'city'=>$request->city,
            'state'=>$request->state,
            'pincode'=>$request->pincode,
            'is_active' => $request->is_active !='' ? $request->is_active : 'yes',
            'address'=>$request->address ? $request->address : NULL,
            'gender'=>$request->gender != '' ? $request->gender : 'other',
            'created_at'=>Carbon::now(),
        ];
        $newDataArr = json_encode($newData);
        
        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id'=>$user->id,
            'timestamp'=>Carbon::now(),
            'ip_address'=>ip2long(\Request::ip()),
            'action'=>'Add',
            'module'=>'Register',
            'message'=>'User newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];
        
        AuditLog::create($auditInfo);
        //User::where('mobile_number','=',$request->mobile_number)->update(['firebase_id'=>$request->firebase_id]);
        $token = explode('|', $user->createToken('auth_token')->plainTextToken, 2);
        $user->refresh();
        $user['token'] = $token[1];
        User::where('mobile_number','=',$request->mobile)->update(['session'=>$user['token']]);
        return response()->json(['code' => '1','msg' => 'Registered successfully.','user'=> $user ? $user : '']);
    }
}

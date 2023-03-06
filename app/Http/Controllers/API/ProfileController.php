<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AuditLog;
use Carbon\Carbon;
use App\Http\Requests\ProfileRequest;
use DataTables;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __construct()
    {
        // $this->middleware('admin');
        $this->main_module = 'User';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function update(ProfileRequest $request, $id){
        $oldUser = User::where('id', '=', $id)->first();
        if (!$oldUser) {
            return $this->sendErrorResponse(array('message' => 'User does not exists'));
        }
        $oldData =  [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            //'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile ? $request->mobile : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $request->date_of_birth : NULL,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'address'=>$request->address ? $request->address : NULL,
            'gender'=>$request->gender,
            //'created_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $userValues = [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
          //  'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile ? $request->mobile : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $request->date_of_birth : NULL,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'address'=>$request->address ? $request->address : NULL,
            'gender'=>$request->gender,
            //'updated_by' => Auth::user()->id,
        ];
        $photo = $request->photo;     
        
        if($photo) {
            $fileNamePhoto = time().'_'.$photo->getClientOriginalName();
            
            $filePath = $photo->storeAs('uploads/users', $fileNamePhoto, 'public');
            // $fileModel->save();

            $userValues['photo'] = $fileNamePhoto;
        }
        User::where('id', '=', $id)->update($userValues);

        $newData =  [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            //'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile ? $request->mobile : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $request->date_of_birth : NULL,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'address'=>$request->address ? $request->address : NULL,
            'gender'=>$request->gender,
            //'updated_by' => Auth::user()->id,
        ];

        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => '1',//Auth::user()->id,
            'timestamp' =>  $this->currentDateTime,
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Profile hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => 'Profile has been updated',
            'profileId' => $id,
        ));
    }
    public function show($id)
    {
        try {
            $profile = User::findOrFail($id);
            return $this->success('Profile Details', $profile, 200);
        } catch (\Exception $e) {
            return $this->failure('Opps! Profile not found', null, 404);
        }
    }
}

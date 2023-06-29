<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Exports\ExportUser;
use Maatwebsite\Excel\Facades\Excel;

class UserAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Users';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request,$export=false){
       
        $data = array('title'=>"User",'main_module'=>'Users');

        $data['search'] = $request->input('search');
        $data['results'] = new User;
        
        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('full_name','LIKE','%'.$data['search'].'%');
            });  
        }
        if(!empty($export))
        { 
            $now = Carbon::now()->format('d-m-Y_H:i:s');
            $exports = new ExportUser($data['results']->orderBy('id','DESC')->paginate(100000000));
            return \Excel::download($exports, 'user_'.$now.'.xlsx');
        }  
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('users');
      
        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.users.users',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add User",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/users/insert'),'frn_id'=>'frm_user'); 
        return view('admin.users.user_edit', $data);
    }
    public function insert(Request $request)
    {
        $check_user = User::where('email_id','=',$request->email_id)
        ->where('is_active','=','yes')
        ->first();
        //echo '<pre>';print_r($request->email);echo '</pre>';exit();
        
        if($request->email_id != ''){
            if(!empty($check_user)){
                return redirect()->route('user_admin')->withInput()->withEroor('User already exists.');
            }
        }
        $date = Carbon::createFromFormat('Y-m-d', $request->date_of_birth)->format('Y-m-d');
        //REMOVE PASSWORD AS SOON AS GET CODE FOR OTP SEND AND LOGIN RELATED
        $userValues = [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile_number ? $request->mobile_number : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $date : NULL,
            'address'=>$request->address ? $request->address : NULL,
            'bio'=>$request->bio ? $request->bio : NULL,
            'achievements'=>$request->achievements ? $request->achievements : NULL,
            'user_level'=>$request->user_level ? $request->user_level : NULL,
            'company_name'=>$request->company_name ? $request->company_name : NULL,
            'gender'=>$request->gender,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file_photo = $request->file_photo;     
        
        if($file_photo) {
            $fileNamePhoto = time().'_'.$file_photo->getClientOriginalName();
            
            $filePath = $file_photo->storeAs('uploads/users', $fileNamePhoto, 'public');
            // $fileModel->save();

            $userValues['photo'] = $fileNamePhoto;
        }
        $file_logo = $request->company_logo;     
        
        if($file_logo) {
            $fileNamePhotoLogo = time().'_'.$file_logo->getClientOriginalName();
            
            $filePath = $file_logo->storeAs('uploads/users', $fileNamePhotoLogo, 'public');
            // $fileModel->save();

            $userValues['company_logo'] = $fileNamePhotoLogo;
        }
        //echo '<pre>';print_r($userValues);echo '</pre>';exit();
        
        $user = User::create($userValues);

        User::where('id','=',$user->id)->update(['session'=>$user->session]);

        $newData =[
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile_number ? $request->mobile_number : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $date : NULL,
            'address'=>$request->address ? $request->address : NULL,
            'bio'=>$request->bio ? $request->bio : NULL,
            'achievements'=>$request->achievements ? $request->achievements : NULL,
            'user_level'=>$request->user_level ? $request->user_level : NULL,
            'company_name'=>$request->company_name ? $request->company_name : NULL,
            'gender'=>$request->gender,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $newDataArr = json_encode($newData);
        
        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id'=>$user->id,
            'timestamp'=>$this->currentDateTime,
            'ip_address'=>ip2long(\Request::ip()),
            'action'=>'Add',
            'module'=>'Register',
            'message'=>'User newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];
        
        AuditLog::create($auditInfo);
       
        return redirect()->route('user_admin')->withInput()->withSuccess('User has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit User", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/users/update/'.$id),'frn_id'=>'frm_users');

        $data['user'] = User::where('id','=',$id)->limit(1)->first();
        if(!empty($data['user'])) {
            return view('admin.users.user_edit', $data);
        }
        else{
            return redirect('/admin/users');
        }
    }
    public function update(Request $request,$id){
      
        $date = Carbon::createFromFormat('Y-m-d', $request->date_of_birth)->format('Y-m-d');
      
        $oldUser = User::where('id',$id)->first();
        $oldData =  [
            'full_name' => ($oldUser->full_name != '') ? $oldUser->full_name : NULL,
            'email_id' => $oldUser->email_id ? $oldUser->email_id : NULL,
            'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $oldUser->mobile_number ? $oldUser->mobile_number : NULL,
            'date_of_birth'=>$oldUser->date_of_birth != '' ? $date : NULL,
            'address'=>$oldUser->address ? $oldUser->address : NULL,
            'bio'=>$oldUser->bio ? $oldUser->bio : NULL,
            'achievements'=>$oldUser->achievements ? $oldUser->achievements : NULL,
            'user_level'=>$oldUser->user_level ? $oldUser->user_level : NULL,
            'company_name'=>$oldUser->company_name ? $oldUser->company_name : NULL,
            'gender'=>$oldUser->gender,
            'is_active' => $oldUser->is_active != '' ? $oldUser->is_active : 'yes',
            'created_by'=> $oldUser->created_by,
            'created_at'=>$oldUser->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile_number ? $request->mobile_number : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $date : NULL,
            'address'=>$request->address ? $request->address : NULL,
            'bio'=>$request->bio ? $request->bio : NULL,
            'achievements'=>$request->achievements ? $request->achievements : NULL,
            'user_level'=>$request->user_level ? $request->user_level : NULL,
            'company_name'=>$request->company_name ? $request->company_name : NULL,
            'gender'=>$request->gender,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,            
        );
        $file_photo = $request->file_photo;     
        
        if($file_photo) {
            $fileNamePhoto = time().'_'.$file_photo->getClientOriginalName();
            
            $filePath = $file_photo->storeAs('uploads/users', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['photo'] = $fileNamePhoto;
        }
        $file_logo = $request->file_logo;     
        
        if($file_logo) {
            $fileNamePhotoLogo = time().'_'.$file_logo->getClientOriginalName();
            
            $filePath = $file_logo->storeAs('uploads/users', $fileNamePhotoLogo, 'public');
            // $fileModel->save();

            $update_array['company_logo'] = $fileNamePhotoLogo;
        }
       
        User::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile_number ? $request->mobile_number : NULL,
            'date_of_birth'=>$request->date_of_birth != '' ? $date : NULL,
            'address'=>$request->address ? $request->address : NULL,
            'bio'=>$request->bio ? $request->bio : NULL,
            'achievements'=>$request->achievements ? $request->achievements : NULL,
            'user_level'=>$request->user_level ? $request->user_level : NULL,
            'company_name'=>$request->company_name ? $request->company_name : NULL,
            'gender'=>$request->gender,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,            

        ];

        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime ,
            'ip_address' => \Request::ip(),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'User hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/users')->with('success','User has been updated successfully.');
    }
   
    public function UserInfo($id)
    {
        $data = array('title' => "Information", 'main_module' => 'Users', 'method' => 'Information');

        $data['user'] = User::where('id', $id)
            ->first();
        
        if (!empty($data['user'])) {
            return view('admin.users.user_info', $data);
        } else {
            return redirect(route('user_admin'));
        }
    }
    public function exportUsers(Request $request){
      return $this->index($request,true);
    }
}

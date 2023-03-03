<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MarketingPoster;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class MarketingAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Marketing';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request){
        $data = array('title'=>"Marketing",'main_module'=>  $this->main_module);

        $data['search'] = $request->input('search');
        $data['results'] = new MarketingPoster;
        
        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('id','LIKE','%'.$data['search'].'%');
            });  
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('marketing_posters');
      
        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.marketing.marketings',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add Marketing",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/marketing-posters/insert'),'frn_id'=>'frm_marketing'); 
        return view('admin.marketing.marketing_edit', $data);
    }
    public function insert(Request $request)
    {
        //REMOVE PASSWORD AS SOON AS GET CODE FOR OTP SEND AND LOGIN RELATED
        $Values = [
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;     
        
        if($file) {
            $fileNamePhoto = time().'_'.$file->getClientOriginalName();
            
            $filePath = $file->storeAs('uploads/marketing', $fileNamePhoto, 'public');
            // $fileModel->save();

            $Values['poster'] = $fileNamePhoto;
        }
        
        $marketing = MarketingPoster::create($Values);

        $newData =[
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $newDataArr = json_encode($newData);
        
        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id'=>Auth::guard('admin')->user()->id,
            'timestamp'=>$this->currentDateTime,
            'ip_address'=>ip2long(\Request::ip()),
            'action'=>'Add',
            'module'=>'Marketing',
            'message'=>'Marketing newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];
        
        AuditLog::create($auditInfo);
       
        return redirect()->route('marketing_admin')->withInput()->withSuccess('Marketing has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Marketing", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/marketing-posters/update/'.$id),'frn_id'=>'frm_marketing');

        $data['marketing'] = MarketingPoster::where('id','=',$id)->limit(1)->first();
        if(!empty($data['marketing'])) {
            return view('admin.marketing.marketing_edit', $data);
        }
        else{
            return redirect('/admin/marketing-posters');
        }
    }
    public function update(Request $request,$id){
      
        $oldMarketing = MarketingPoster::where('id',$id)->first();
        $oldData =  [
            'remarks' => ($oldMarketing->remarks != '') ? $oldMarketing->remarks : NULL,
            'created_by'=> $oldMarketing->created_by,
            'created_at'=>$oldMarketing->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,            
        );
        $file = $request->file;     
        
        if($file) {
            $fileNamePhoto = time().'_'.$file->getClientOriginalName();
            
            $filePath = $file->storeAs('uploads/marketing', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['poster'] = $fileNamePhoto;
        }
        MarketingPoster::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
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
            'message' => 'Marketing Poster hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/marketing-posters')->with('success','Marketing Poster has been updated successfully.');
    }
}

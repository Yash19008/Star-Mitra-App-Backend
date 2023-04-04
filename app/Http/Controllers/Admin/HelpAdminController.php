<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Help;
use App\Models\HelpCategory;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class HelpAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Help';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request){
        $data = array('title'=>"Help",'main_module'=>'Downloads');

        $data['search'] = $request->input('search');
        $data['results'] = new Help;
        
        if($data['search']!=''){
            $data['results'] = $data['results']->whereHas('help_category',function($query) use ($data){
                $query->where('category_name','LIKE','%'.$data['search'].'%');
            });  
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('helps');
      
        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.helps.helps',$data);
    }
    public function help_admin_list(Request $request){
        $data = array('title'=>"Help Category List",'main_module'=>'Helps');

        $data['search'] = $request->input('search');
        $data['results'] = new HelpCategory;
        
        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('category_name','LIKE','%'.$data['search'].'%');
            });  
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('help_categories');
      
        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.helps.help_cat',$data);
    }
    public function help_admin_add()
    {
        $data = array('title'=>" Add Help Category",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/help-cat/insert'),'frn_id'=>'frm_help_cat'); 
        return view('admin.helps.help_cat_edit', $data);
    }
    public function download_cat_insert(Request $request)
    {
        $helpValue = [
            'category_name'=>$request->category_name,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;     
        
        if($file) {
            $fileNamePhoto = time().'_'.$file->getClientOriginalName();
            
            $filePath = $file->storeAs('uploads/downloads', $fileNamePhoto, 'public');
            // $fileModel->save();

            $helpValue['thumbnail_image'] = $fileNamePhoto;
        }
        
        $download = DownloadCategory::create($downloadValues);

        $newData =[
            'category_name'=>$request->category_name,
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
            'module'=>'Helps',
            'message'=>'Help category newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];
        
        AuditLog::create($auditInfo);
       
        return redirect()->route('help_admin_cat')->withInput()->withSuccess('Help category has been added successfully.');
    }
}

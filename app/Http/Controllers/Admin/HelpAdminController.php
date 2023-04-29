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
        $data = array('title'=>"Help",'main_module'=>'Help');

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
    public function help_admin_insert(Request $request)
    {
        $helpValue = [
            'category_name'=>$request->category_name,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;     
        
        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());
            
            $filePath = $file->storeAs('uploads/helps', $fileNamePhoto, 'public');
            // $fileModel->save();

            $helpValue['thumbnail_image'] = $fileNamePhoto;
        }
        
        $help = HelpCategory::create($helpValue);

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
    public function help_admin_edit($id){
        $data = array('title'=>" Edit Help Category", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/help-cat/update/'.$id),'frn_id'=>'frm_help_cat');

        $data['help_category'] = HelpCategory::where('id','=',$id)->limit(1)->first();
        if(!empty($data['help_category'])) {
            return view('admin.helps.help_cat_edit', $data);
        }
        else{
            return redirect('/admin/help_cat');
        }
    }
    public function help_admin_update(Request $request,$id){
        $oldHelp = HelpCategory::where('id',$id)->first();
      
        $oldData =  [
            'category_name'=>$oldHelp->category_name,
            'is_active'=>$oldHelp->is_active,
            'created_by'=> $oldHelp->created_by,
            'created_at'=>$oldHelp->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'category_name'=>$request->category_name,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,            
        );
        
        $file = $request->file;     
        
        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());
            
            $filePath = $file->storeAs('uploads/helps', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['thumbnail_image'] = $fileNamePhoto;
        }
        
        HelpCategory::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'help_category'=>$request->help_category,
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
            'message' => 'Help Category hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/help-cat')->with('success','Help category has been updated successfully.');
    }
    public function add()
    {
        $data = array('title'=>" Add Help",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/helps/insert'),'frn_id'=>'frm_help'); 
        $data['help_category'] = HelpCategory::where('is_active','yes')->get();
        return view('admin.helps.help_edit', $data);
    }
    public function insert(Request $request)
    {
        $helpValues = [
            'help_category_id'=>$request->help_category_id,
            'title' => ($request->title != '') ? $request->title : NULL,
            'description' => ($request->description != '') ? $request->description : NULL,
            'video_link' => ($request->video_link != '') ? $request->video_link : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        
        $help = Help::create($helpValues);

        $newData =[
            'help_category_id'=>$request->help_category_id,
            'title' => ($request->title != '') ? $request->title : NULL,
            'description' => ($request->description != '') ? $request->description : NULL,
            'video_link' => ($request->video_link != '') ? $request->video_link : NULL,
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
            'message'=>'Help newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];
        
        AuditLog::create($auditInfo);
       
        return redirect()->route('help_admin')->withInput()->withSuccess('Help has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Help", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/helps/update/'.$id),'frn_id'=>'frm_help');

        $data['help'] = Help::where('id','=',$id)->limit(1)->first();
        $data['help_category'] = HelpCategory::where('is_active','yes')->get();
        if(!empty($data['help'])) {
            return view('admin.helps.help_edit', $data);
        }
        else{
            return redirect('/admin/helps');
        }
    }
    public function update(Request $request,$id){
      
        $oldHelp = Help::where('id',$id)->first();
        $oldData =  [
            'help_category_id'=>$oldHelp->help_category_id,
            'title' => ($oldHelp->title) ,
            'description' => ($oldHelp->description ) ,
            'video_link' => ($oldHelp->video_link ),
            'created_by'=> $oldHelp->created_by,
            'created_at'=>$oldHelp->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'help_category_id'=>$request->help_category_id,
            'title' => ($request->title != '') ? $request->title : NULL,
            'description' => ($request->description != '') ? $request->description : NULL,
            'video_link' => ($request->video_link != '') ? $request->video_link : NULL,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,            
        );
        
        Help::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'help_category_id'=>$request->help_category_id,
            'title' => ($request->title != '') ? $request->title : NULL,
            'description' => ($request->description != '') ? $request->description : NULL,
            'video_link' => ($request->video_link != '') ? $request->video_link : NULL,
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
            'message' => 'Help hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/helps')->with('success','Help has been updated successfully.');
    }
}

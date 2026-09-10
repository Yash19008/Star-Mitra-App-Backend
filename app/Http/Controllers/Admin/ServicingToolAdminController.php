<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServicingTool;
use App\Models\ServicingToolCategory;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ServicingToolAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'ServicingTools';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request){
        $data = array('title'=>"Servicing Tools",'main_module'=> $this->main_module );

        $data['search'] = $request->input('search');
        $data['results'] = new ServicingTool;

        if($data['search']!=''){
            $data['results'] = $data['results']->whereHas('servicing_tool_category',function($query) use ($data){
                $query->where('category_name','LIKE','%'.$data['search'].'%');
            });
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('servicing_tools');

        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.servicing_tools.servicing_tools',$data);
    }
    public function servicing_admin_list(Request $request){
        $data = array('title'=>"Servicing Category List",'main_module'=>$this->main_module);

        $data['search'] = $request->input('search');
        $data['results'] = new ServicingToolCategory;

        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('category_name','LIKE','%'.$data['search'].'%');
            });
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('servicing_tool_categories');

        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.servicing_tools.servicing_tool_category',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add Servicing Tools",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/servicing-tools/insert'),'frn_id'=>'frm_servicing_tools');
        $data['servicing_tool_category'] = ServicingToolCategory::where('is_active','yes')->get();
        return view('admin.servicing_tools.servicing_tool_edit', $data);
    }
    public function servicing_admin_add()
    {
        $data = array('title'=>" Add Servicing Tools Category",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/servicing-tools-cat/insert'),'frn_id'=>'frm_sales_cat');
        return view('admin.servicing_tools.servicing_tool_cat_edit', $data);
    }
    public function insert(Request $request)
    {
        $salesValues = [
            'servicing_tools_category_id'=>$request->servicing_tools_category_id,
            'remarks' => ($request->remark != '') ? $request->remark : NULL,
            'message' => ($request->message != '') ? $request->message : NULL,
            'link'=>$request->link ? $request->link : NULL,
            'is_new' => $request->is_new ?? 'false',
            'is_new_expiry' => $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : NULL,
            'is_new_days' => $request->is_new_expiry ?? NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;

        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/servicing_tools', $fileNamePhoto, 'public');
            // $fileModel->save();

            $salesValues['file_name'] = $fileNamePhoto;
        }

        $sales = ServicingTool::create($salesValues);

        $newData =[
            'servicing_tools_category_id'=>$request->servicing_tools_category_id,
            'remark' => ($request->remark != '') ? $request->remark : NULL,
            'message' => ($request->message != '') ? $request->message : NULL,
            'link'=>$request->link ? $request->link : NULL,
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
            'module'=>'Servicing Tools',
            'message'=>'Servicing Tools newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];

        AuditLog::create($auditInfo);

        return redirect()->route('servicing_admin')->withInput()->withSuccess('Servicing tools has been added successfully.');
    }
    public function servicing_admin_insert(Request $request)
    {
        $request->validate([
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512'
        ]);

        $salesValues = [
            'category_name'=>$request->category_name,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;

        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/servicing_tools', $fileNamePhoto, 'public');
            // $fileModel->save();

            $salesValues['thumbnail_image'] = $fileNamePhoto;
        }

        $iconFile = $request->file('icon');
        if($iconFile) {
            $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/servicing_tools', $iconFileName, 'public');
            $salesValues['icon'] = $iconFileName;
        }

        $sales = ServicingToolCategory::create($salesValues);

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
            'module'=>'Servicing Tools',
            'message'=>'Servicing tools category newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];

        AuditLog::create($auditInfo);

        return redirect()->route('servicing_cat_admin')->withInput()->withSuccess('Servicing Tools Category has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Servicing Tools", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/servicing-tools/update/'.$id),'frn_id'=>'frm_servicing_tools_edit');

        $data['servicing_tools'] = ServicingTool::where('id','=',$id)->limit(1)->first();
        $data['servicing_tool_category'] = ServicingToolCategory::where('is_active','yes')->get();
        if(!empty($data['servicing_tools'])) {
            return view('admin.servicing_tools.servicing_tool_edit', $data);
        }
        else{
            return redirect('/admin/servicing-tools');
        }
    }
    public function update(Request $request,$id){

        $oldSales = ServicingTool::where('is_active','yes')->where('id',$id)->first();
        $oldData =  [
            'servicing_tools_category_id'=>$oldSales->servicing_tools_category_id,
            'remarks' => ($oldSales->remark != '') ? $oldSales->remark : NULL,
            'message' => ($oldSales->message != '') ? $oldSales->message : NULL,
            'link'=>$oldSales->link,
            'created_by'=> $oldSales->created_by,
            'created_at'=>$oldSales->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'servicing_tools_category_id'=>$request->servicing_tools_category_id,
            'remarks' => ($request->remark != '') ? $request->remark : NULL,
            'message' => ($request->message != '') ? $request->message : NULL,
            'link'=>$request->link ? $request->link : NULL,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        );
        if($oldSales->is_new_days != $request->is_new_expiry)
        {
            $update_array['is_new'] = $request->is_new ?? 'false';
            $update_array['is_new_expiry'] = $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : NULL;
            $update_array['is_new_days'] = $request->is_new_expiry;
        }
        $file = $request->file;

        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/servicing-tools', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['file_name'] = $fileNamePhoto;
        }

        ServicingTool::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'servicing_tools_category_id'=>$request->servicing_tools_category_id,
            'remarks' => ($request->remark != '') ? $request->remark : NULL,
            'message' => ($request->message != '') ? $request->message : NULL,
            'link'=>$request->link ? $request->link : NULL,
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
            'message' => 'Servicing Tools has been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/servicing-tools')->with('success','Servicing Tool has been updated successfully.');
    }
    public function servicing_admin_edit($id){
        $data = array('title'=>" Edit Servicing Tools Category", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/servicing-tools-cat/update/'.$id),'frn_id'=>'frm_servicing_cat');

        $data['servicing_tool_category'] = ServicingToolCategory::where('id','=',$id)->limit(1)->first();
        if(!empty($data['servicing_tool_category'])) {
            return view('admin.servicing_tools.servicing_tool_cat_edit', $data);
        }
        else{
            return redirect('/admin/servicing-tools-cat');
        }
    }
    public function servicing_admin_update(Request $request,$id){
        $request->validate([
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512'
        ]);

        $oldSales = ServicingToolCategory::where('id',$id)->first();
        $oldData =  [
            'category_name'=>$oldSales->category_name,
            'is_active'=>$oldSales->is_active,
            'created_by'=> $oldSales->created_by,
            'created_at'=>$oldSales->created_at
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

            $filePath = $file->storeAs('uploads/servicing-tools', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['thumbnail_image'] = $fileNamePhoto;
        }

        $iconFile = $request->file('icon');
        if($iconFile) {
            $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/servicing_tools', $iconFileName, 'public');
            $update_array['icon'] = $iconFileName;
        }

        ServicingToolCategory::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'category_name'=>$request->category_name,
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
            'message' => 'Servicing tools Category has been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/servicing-tools-cat')->with('success','Servicing Tools category has been updated successfully.');
    }
}

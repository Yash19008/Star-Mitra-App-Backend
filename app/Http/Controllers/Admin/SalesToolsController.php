<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesTools;
use App\Models\SalesToolCategory;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SalesToolsController extends Controller
{
public function __construct()
{
    $this->middleware('admin');
    $this->main_module = 'SalesTools';
    $current = Carbon::now();
    $this->currentDateTime = $current->toDateTimeString();
}
public function index(Request $request){
    $data = array('title'=>"SalesTools",'main_module'=> $this->main_module );

    $data['search'] = $request->input('search');
    $data['results'] = new SalesTools;

    if($data['search']!=''){
        $data['results'] = $data['results']->whereHas('sales_category',function($query) use ($data){
            $query->where('category_name','LIKE','%'.$data['search'].'%');
        });
    }
    $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
    $data['tbl'] = Common_function::encrypt('sales_tools');


    $data['results']->appends(['search'=>$data['search']]);
    return view('admin.sales_tools.sales_tools',$data);
}
public function sales_admin_list(Request $request){
    $data = array('title'=>"Sales Category List",'main_module'=>$this->main_module);

    $data['search'] = $request->input('search');
    $data['results'] = new SalesToolCategory;

    if($data['search']!=''){
        $data['results'] = $data['results']->where(function($query) use ($data){
            $query->where('category_name','LIKE','%'.$data['search'].'%');
        });
    }
    $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
    $data['tbl'] = Common_function::encrypt('sales_tool_categories');

    $data['results']->appends(['search'=>$data['search']]);
    return view('admin.sales_tools.sales_tools_category',$data);
}
public function add()
{
    $data = array('title'=>" Add Sales Tools",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/sales-tools/insert'),'frn_id'=>'frm_sales_tools');
    $data['sales_tool_category'] = SalesToolCategory::where('is_active','yes')->get();
    return view('admin.sales_tools.sales_tools_edit', $data);
}
public function sales_admin_add()
{
    $data = array('title'=>" Add Sales Tools Category",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/sales-tools-cat/insert'),'frn_id'=>'frm_sales_cat');
    return view('admin.sales_tools.sales_tool_cat_edit', $data);
}
public function insert(Request $request)
{
    $salesValues = [
        'sales_tools_category_id'=>$request->sales_tools_category_id,
        'link'=>$request->link ? $request->link : NULL,
        'remarks' => ($request->remark != '') ? $request->remark : NULL,
        'is_new' => $request->is_new ?? 'false',
        'is_new_expiry' => $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : NULL,
        'is_new_days' => $request->is_new_expiry ?? NULL,
        'created_at'=>$this->currentDateTime,
        'created_by'=>Auth::guard('admin')->user()->id,
    ];
    $file = $request->file;

    if($file) {
        $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

        $filePath = $file->storeAs('uploads/sales_tools', $fileNamePhoto, 'public');
        // $fileModel->save();

        $salesValues['file_name'] = $fileNamePhoto;
    }

    $sales = SalesTools::create($salesValues);

    $newData =[
        'sales_tools_category_id'=>$request->sales_tools_category_id,
        'remark' => ($request->remark != '') ? $request->remark : NULL,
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
        'module'=>'Sales Tools',
        'message'=>'Sales Tools newly added.',
        'old_data'=>'',
        'new_data'=> $newDataArr,
        'other_info'=>'',
    ];

    AuditLog::create($auditInfo);

    return redirect()->route('sales_admin')->withInput()->withSuccess('Sales tools has been added successfully.');
}
public function sales_admin_insert(Request $request)
{
    $request->validate([
        'icon' => 'nullable|image|mimes:png|dimensions:max_width=500,max_height=500'
    ]);

    $salesValues = [
        'category_name'=>$request->category_name,
        'created_at'=>$this->currentDateTime,
        'created_by'=>Auth::guard('admin')->user()->id,
    ];
    $file = $request->file;

    if($file) {
        $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

        $filePath = $file->storeAs('uploads/sales_tools', $fileNamePhoto, 'public');
        // $fileModel->save();

        $salesValues['thumbnail_image'] = $fileNamePhoto;
    }

    $iconFile = $request->file('icon');
    if($iconFile) {
        $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
        $iconFile->storeAs('uploads/sales_tools', $iconFileName, 'public');
        $salesValues['icon'] = $iconFileName;
    }

    $sales = SalesToolCategory::create($salesValues);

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
        'module'=>'Sales Tools',
        'message'=>'Sales tools category newly added.',
        'old_data'=>'',
        'new_data'=> $newDataArr,
        'other_info'=>'',
    ];

    AuditLog::create($auditInfo);

    return redirect()->route('sales_cat_admin')->withInput()->withSuccess('Sales Tools Category has been added successfully.');
}
public function edit($id){
    $data = array('title'=>" Edit Sales Tools", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/sales-tools/update/'.$id),'frn_id'=>'frm_sales_tools_edit');

    $data['sales_tools'] = SalesTools::where('id','=',$id)->limit(1)->first();
    $data['sales_tool_category'] = SalesToolCategory::where('is_active','yes')->get();
    if(!empty($data['sales_tools'])) {
        return view('admin.sales_tools.sales_tools_edit', $data);
    }
    else{
        return redirect('/admin/sales-tools');
    }
}
public function update(Request $request,$id){

    $oldSales = SalesTools::where('is_active','yes')->where('id',$id)->first();
    $oldData =  [
        'sales_tools_category_id'=>$oldSales->sales_tools_category_id,
        'link'=>$oldSales->link ? $oldSales->link : NULL,
        'remarks' => ($oldSales->remark != '') ? $oldSales->remark : NULL,
        'created_by'=> $oldSales->created_by,
        'created_at'=>$oldSales->created_at
    ];
    $oldDataArr = json_encode($oldData);
    // UPDATE ARRAY
    $update_array = array(
        'sales_tools_category_id'=>$request->sales_tools_category_id,
        'remarks' => ($request->remark != '') ? $request->remark : NULL,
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

        $filePath = $file->storeAs('uploads/sales_tools', $fileNamePhoto, 'public');
        // $fileModel->save();

        $update_array['file_name'] = $fileNamePhoto;
    }

    SalesTools::where('id','=',$id)
            ->update($update_array);

    $newData =  [
        'sales_tools_category_id'=>$request->sales_tools_category_id,
        'remarks' => ($request->remark != '') ? $request->remark : NULL,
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
        'message' => 'Sales Tools has been updated',
        'old_data' => $oldDataArr,
        'new_data' => $newDataArr,
        'other_info' => '',
    ];
    AuditLog::create($auditInfo);
    return redirect('/admin/sales-tools')->with('success','Sales Tool has been updated successfully.');
}
public function sales_admin_edit($id){
    $data = array('title'=>" Edit Sales Tools Category", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/sales-tools-cat/update/'.$id),'frn_id'=>'frm_sales_cat');

    $data['sales_tool_category'] = SalesToolCategory::where('id','=',$id)->limit(1)->first();
    if(!empty($data['sales_tool_category'])) {
        return view('admin.sales_tools.sales_tool_cat_edit', $data);
    }
    else{
        return redirect('/admin/sales-tools-cat');
    }
}
public function sales_admin_update(Request $request,$id){
    $request->validate([
        'icon' => 'nullable|image|mimes:png|dimensions:max_width=500,max_height=500'
    ]);

    $oldSales = SalesToolCategory::where('id',$id)->first();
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

        $filePath = $file->storeAs('uploads/sales-tools', $fileNamePhoto, 'public');
        // $fileModel->save();

        $update_array['thumbnail_image'] = $fileNamePhoto;
    }

    $iconFile = $request->file('icon');
    if($iconFile) {
        $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
        $iconFile->storeAs('uploads/sales_tools', $iconFileName, 'public');
        $update_array['icon'] = $iconFileName;
    }

    SalesToolCategory::where('id','=',$id)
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
        'message' => 'Sales tools Category hase been updated',
        'old_data' => $oldDataArr,
        'new_data' => $newDataArr,
        'other_info' => '',
    ];
    AuditLog::create($auditInfo);
    return redirect('/admin/sales-tools-cat')->with('success','Sales Tools category has been updated successfully.');
}
}

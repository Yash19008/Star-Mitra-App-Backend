<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Download;
use App\Models\DownloadCategory;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DownloadController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Downloads';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request){
        $data = array('title'=>"Downloads",'main_module'=>'Downloads');

        $data['search'] = $request->input('search');
        $data['results'] = new Download;

        if($data['search']!=''){
            $data['results'] = $data['results']->whereHas('download_category',function($query) use ($data){
                $query->where('category_name','LIKE','%'.$data['search'].'%');
            });
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('downloads');

        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.downloads.downloads',$data);
    }
    public function download_cat_list(Request $request){
        $data = array('title'=>"Download Category List",'main_module'=>'Downloads');

        $data['search'] = $request->input('search');
        $data['results'] = new DownloadCategory;

        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('category_name','LIKE','%'.$data['search'].'%');
            });
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('download_categories');

        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.downloads.download_category',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add Download",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/downloads/insert'),'frn_id'=>'frm_download');
        $data['download_category'] = DownloadCategory::where('is_active','yes')->get();
        return view('admin.downloads.download_edit', $data);
    }
    public function download_cat_add()
    {
        $data = array('title'=>" Add Download Category",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/download-cat/insert'),'frn_id'=>'frm_download_cat');
        return view('admin.downloads.download_cat_edit', $data);
    }
    public function insert(Request $request)
    {

        //REMOVE PASSWORD AS SOON AS GET CODE FOR OTP SEND AND LOGIN RELATED
        $downloadValues = [
            'download_category_id'=>$request->download_category_id,
            'remark' => ($request->remark != '') ? $request->remark : NULL,
            'is_new' => $request->is_new ?? 'false',
            'is_new_expiry' => $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : NULL,
            'is_new_days' => $request->is_new_expiry ?? NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;

        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/downloads', $fileNamePhoto, 'public');
            // $fileModel->save();

            $downloadValues['file_name'] = $fileNamePhoto;
        }

        $download = Download::create($downloadValues);

        $newData =[
            'download_category_id'=>$request->download_category_id,
            'remark' => ($request->remark != '') ? $request->remark : NULL,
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
            'module'=>'Downloads',
            'message'=>'Download newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];

        AuditLog::create($auditInfo);

        return redirect()->route('download_admin')->withInput()->withSuccess('Download has been added successfully.');
    }
    public function download_cat_insert(Request $request)
    {
        $request->validate([
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=500,max_height=500'
        ]);

        $downloadValues = [
            'category_name'=>$request->category_name,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;

        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/downloads', $fileNamePhoto, 'public');
            // $fileModel->save();

            $downloadValues['thumbnail_image'] = $fileNamePhoto;
        }

        $iconFile = $request->file('icon');
        if($iconFile) {
            $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/downloads', $iconFileName, 'public');
            $downloadValues['icon'] = $iconFileName;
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
            'module'=>'Downloads',
            'message'=>'Download category newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];

        AuditLog::create($auditInfo);

        return redirect()->route('download_cat_admin')->withInput()->withSuccess('Download category has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Download", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/downloads/update/'.$id),'frn_id'=>'frm_download_edit');

        $data['download'] = Download::where('id','=',$id)->limit(1)->first();
        $data['download_category'] = DownloadCategory::where('is_active','yes')->get();
        if(!empty($data['download'])) {
            return view('admin.downloads.download_edit', $data);
        }
        else{
            return redirect('/admin/downloads');
        }
    }
    public function update(Request $request,$id){

        $oldDownload = Download::where('id',$id)->first();
        $oldData =  [
            'download_category_id'=>$oldDownload->download_category_id,
            'remark' => ($oldDownload->remark != '') ? $oldDownload->remark : NULL,
            'created_by'=> $oldDownload->created_by,
            'created_at'=>$oldDownload->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'download_category_id'=>$request->download_category_id,
            'remark' => ($request->remark != '') ? $request->remark : NULL,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        );

        if($oldDownload->is_new_days != $request->is_new_expiry)
        {
            $update_array['is_new'] = $request->is_new ?? 'false';
            $update_array['is_new_expiry'] = $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : NULL;
            $update_array['is_new_days'] = $request->is_new_expiry;
        }

        $file = $request->file;

        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/downloads', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['file_name'] = $fileNamePhoto;
        }

        Download::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'download_category_id'=>$request->download_category_id,
            'remark' => ($request->remark != '') ? $request->remark : NULL,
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
            'message' => 'Download hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/downloads')->with('success','Download has been updated successfully.');
    }
    public function download_cat_edit($id){
        $data = array('title'=>" Edit Download Category", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/download-cat/update/'.$id),'frn_id'=>'frm_download_cat');

        $data['download_category'] = DownloadCategory::where('id','=',$id)->limit(1)->first();
        if(!empty($data['download_category'])) {
            return view('admin.downloads.download_cat_edit', $data);
        }
        else{
            return redirect('/admin/download_cat');
        }
    }
    public function download_cat_update(Request $request,$id){
        $request->validate([
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=500,max_height=500'
        ]);

        $oldDownload = DownloadCategory::where('id',$id)->first();
        $oldData =  [
            'category_name'=>$oldDownload->category_name,
            'is_active'=>$oldDownload->is_active,
            'created_by'=> $oldDownload->created_by,
            'created_at'=>$oldDownload->created_at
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

            $filePath = $file->storeAs('uploads/downloads', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['thumbnail_image'] = $fileNamePhoto;
        }

        $iconFile = $request->file('icon');
        if($iconFile) {
            $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/downloads', $iconFileName, 'public');
            $update_array['icon'] = $iconFileName;
        }

        DownloadCategory::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'download_category'=>$request->download_category,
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
            'message' => 'Download Category hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/download-cat')->with('success','Download category has been updated successfully.');
    }
}

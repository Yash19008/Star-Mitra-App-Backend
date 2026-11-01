<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MarketingPoster;
use App\Models\MarketingCategory;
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
    public function marketing_cat_list(Request $request){
        $data = array('title'=>"Marketing Category",'main_module'=>  $this->main_module);

        $data['search'] = $request->input('search');
        $data['results'] = MarketingCategory::with('parent');

        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('category_name','LIKE','%'.$data['search'].'%');
            });
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('marketing_categories');

        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.marketing.marketing_category',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add Marketing",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/marketing-posters/insert'),'frn_id'=>'frm_marketing');
        $data['marketing_category'] = MarketingCategory::with(['children' => function($q) { $q->where('is_active', 'yes')->orderBy('category_name', 'ASC'); }])->whereNull('parent_id')->where('is_active', 'yes')->orderBy('category_name', 'ASC')->get();
        return view('admin.marketing.marketing_edit', $data);
    }
    public function marketing_cat_add()
    {
        $data = array('title'=>" Add Marketing Category",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/marketing-cat/insert'),'frn_id'=>'frm_marketing_cat');
        $data['parent_categories'] = MarketingCategory::where(function($q) {
            $q->whereNull('parent_id')->orWhere('parent_id', 0);
        })->orderBy('category_name', 'ASC')->get();
        return view('admin.marketing.marketing_category_edit', $data);
    }
    public function insert(Request $request)
    {
        if (!$request->hasFile('file') && empty($request->vimeo_link)) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Please provide either a Poster Image or a Video Link.']);
        }
        //REMOVE PASSWORD AS SOON AS GET CODE FOR OTP SEND AND LOGIN RELATED
        $Values = [
            'marketing_category_id' => ($request->marketing_category_id != '') ? $request->marketing_category_id : NULL,
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'is_paid' => in_array($request->is_paid, ['free', 'paid']) ? $request->is_paid : 'free',
            'is_new' => $request->is_new ?? 'false',
            'is_new_expiry' => $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : NULL,
            'is_new_days' => $request->is_new_expiry ?? NULL,
            'vimeo_link' => ($request->vimeo_link != '') ? $request->vimeo_link : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;

        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/marketing', $fileNamePhoto, 'public');
            // $fileModel->save();

            $Values['poster'] = $fileNamePhoto;
        }

        $marketing = MarketingPoster::create($Values);

        $newData =[
            'marketing_category_id' => ($request->marketing_category_id != '') ? $request->marketing_category_id : NULL,
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'is_paid' => in_array($request->is_paid, ['free', 'paid']) ? $request->is_paid : 'free',
            'vimeo_link' => ($request->vimeo_link != '') ? $request->vimeo_link : NULL,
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
    public function marketing_cat_insert(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:marketing_categories,id',
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512'
        ]);

        $catValues = [
            'category_name'=>$request->category_name,
            'parent_id' => !empty($request->parent_id) ? $request->parent_id : null,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;

        if($file) {
            $fileNamePhoto =time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/marketing', $fileNamePhoto, 'public');
            // $fileModel->save();

            $catValues['thumbnail_image'] = $fileNamePhoto;
        }

        $iconFile = $request->file('icon');
        if($iconFile) {
            $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/marketing', $iconFileName, 'public');
            $catValues['icon'] = $iconFileName;
        }

        $marketing = MarketingCategory::create($catValues);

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
            'module'=>'Marketing',
            'message'=>'Marketing category newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];

        AuditLog::create($auditInfo);

        return redirect()->route('marketing_cat_admin')->withInput()->withSuccess('Marketing category has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Marketing", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/marketing-posters/update/'.$id),'frn_id'=>'frm_marketing_edit');

        $data['marketing'] = MarketingPoster::where('id','=',$id)->limit(1)->first();
        $data['marketing_category'] = MarketingCategory::with(['children' => function($q) { $q->where('is_active', 'yes')->orderBy('category_name', 'ASC'); }])->whereNull('parent_id')->where('is_active', 'yes')->orderBy('category_name', 'ASC')->get();
        if(!empty($data['marketing'])) {
            return view('admin.marketing.marketing_edit', $data);
        }
        else{
            return redirect('/admin/marketing-posters');
        }
    }
    public function update(Request $request,$id){
        
        $oldMarketing = MarketingPoster::where('id',$id)->first();
        if (!$request->hasFile('file') && empty($request->vimeo_link) && empty($oldMarketing->poster) && empty($oldMarketing->vimeo_link)) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Please provide either a Poster Image or a Video Link.']);
        }
        $oldData =  [
            'marketing_category_id' => ($oldMarketing->marketing_category_id != '') ? $oldMarketing->marketing_category_id : NULL,
            'remarks' => ($oldMarketing->remarks != '') ? $oldMarketing->remarks : NULL,
            'is_paid' => $oldMarketing->is_paid,
            'created_by'=> $oldMarketing->created_by,
            'created_at'=>$oldMarketing->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'marketing_category_id' => ($request->marketing_category_id != '') ? $request->marketing_category_id : NULL,
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'is_paid' => in_array($request->is_paid, ['free', 'paid']) ? $request->is_paid : 'free',
            'vimeo_link' => ($request->vimeo_link != '') ? $request->vimeo_link : NULL,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        );

        if($oldMarketing->is_new_days != $request->is_new_expiry)
        {
            $update_array['is_new'] = $request->is_new ?? 'false';
            $update_array['is_new_expiry'] = $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : NULL;
            $update_array['is_new_days'] = $request->is_new_expiry;
        }

        $file = $request->file;

        if($file) {
            $fileNamePhoto =time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/marketing', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['poster'] = $fileNamePhoto;
        }
        MarketingPoster::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'marketing_category_id' => ($request->marketing_category_id != '') ? $request->marketing_category_id : NULL,
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'is_paid' => in_array($request->is_paid, ['free', 'paid']) ? $request->is_paid : 'free',
            'vimeo_link' => ($request->vimeo_link != '') ? $request->vimeo_link : NULL,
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
    public function marketing_cat_edit($id){
        $data = array('title'=>" Edit Marketing Category", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/marketing-cat/update/'.$id),'frn_id'=>'frm_marketing_cat');

        $data['marketing_category'] = MarketingCategory::where('id','=',$id)->limit(1)->first();
        $data['parent_categories'] = MarketingCategory::where(function($q) {
            $q->whereNull('parent_id')->orWhere('parent_id', 0);
        })->where('id', '!=', $id)->orderBy('category_name', 'ASC')->get();
        if(!empty($data['marketing_category'])) {
            return view('admin.marketing.marketing_category_edit', $data);
        }
        else{
            return redirect('/admin/marketing_cat');
        }
    }
    public function marketing_cat_update(Request $request,$id){
        $request->validate([
            'category_name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:marketing_categories,id|not_in:' . $id,
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512'
        ]);

        $oldMarketing = MarketingCategory::where('id',$id)->first();
        $oldData =  [
            'category_name'=>$oldMarketing->category_name,
            'is_active'=>$oldMarketing->is_active,
            'created_by'=> $oldMarketing->created_by,
            'created_at'=>$oldMarketing->created_at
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
            $fileNamePhoto =time().'_'.trim($file->getClientOriginalName());

            $filePath = $file->storeAs('uploads/marketing', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['thumbnail_image'] = $fileNamePhoto;
        }

        $iconFile = $request->file('icon');
        if($iconFile) {
            $iconFileName = time().'_icon_'.trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/marketing', $iconFileName, 'public');
            $update_array['icon'] = $iconFileName;
        }

        MarketingCategory::where('id','=',$id)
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
            'message' => 'Marketing Category hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/marketing-cat')->with('success','Marketing category has been updated successfully.');
    }
}

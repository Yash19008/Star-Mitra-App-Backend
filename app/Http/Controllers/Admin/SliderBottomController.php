<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SliderBottom;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SliderBottomController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Bottom Sliders';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request){
        $data = array('title'=>"Sliders",'main_module'=>  $this->main_module);
        $data['results'] = new SliderBottom;
       
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('slider_bottoms');
      
        return view('admin.sliders.slider_bottom',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add Slider",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/bottom-sliders/insert'),'frn_id'=>'frm_bottom_slider'); 
        return view('admin.sliders.slider_bottom_edit', $data);
    }
    public function insert(Request $request)
    {
        //REMOVE PASSWORD AS SOON AS GET CODE FOR OTP SEND AND LOGIN RELATED
        $Values = [
            'link'=>$request->link != '' ? $request->link : NULL,
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $file = $request->file;     
            
        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());
            
            $filePath = $file->storeAs('uploads/sliders', $fileNamePhoto, 'public');
            // $fileModel->save();

            $Values['slider'] = $fileNamePhoto;
        }
        
        $slider = SliderBottom::create($Values);

        $newData =[
            'link'=>$request->link != '' ? $request->link : NULL,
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
            'module'=>'Slider',
            'message'=>'Slider newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];
        
        AuditLog::create($auditInfo);
       
        return redirect()->route('bottom_slider_admin')->withInput()->withSuccess('Slider has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Slider", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/bottom-sliders/update/'.$id),'frn_id'=>'frm_edit_bottom_slider');

        $data['slider'] = SliderBottom::where('id','=',$id)->limit(1)->first();
        if(!empty($data['slider'])) {
            return view('admin.sliders.slider_bottom_edit', $data);
        }
        else{
            return redirect('/admin/bottom-sliders');
        }
    }
    public function update(Request $request,$id){
      
        $oldSlider = SliderBottom::where('id',$id)->first();
        $oldData =  [
            'link'=>$oldSlider->link != '' ? $oldSlider->link : NULL,
            'remarks' => ($oldSlider->remarks != '') ? $oldSlider->remarks : NULL,
            'created_by'=> $oldSlider->created_by,
            'created_at'=>$oldSlider->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'link'=>$request->link != '' ? $request->link : NULL,
            'remarks' => ($request->remarks != '') ? $request->remarks : NULL,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,            
        );
        $file = $request->file;     
        
        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());
            
            $filePath = $file->storeAs('uploads/sliders', $fileNamePhoto, 'public');
            // $fileModel->save();

            $update_array['slider'] = $fileNamePhoto;
        }
        SliderBottom::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'link'=>$request->link != '' ? $request->link : NULL,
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
            'message' => 'Slider Poster has been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/bottom-sliders')->with('success','Slider has been updated successfully.');
    }
}

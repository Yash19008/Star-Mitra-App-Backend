<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proposal;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Proposal';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request){
       
        $data = array('title'=>"Proposal",'main_module'=>'Proposal');

        $data['search'] = $request->input('search');
        $data['results'] = new Proposal;
        
        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('client_name','LIKE','%'.$data['search'].'%');
            });  
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('proposals');
      
        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.proposals.proposals',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add User",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/proposals/insert'),'frn_id'=>'frm_proposal'); 
        return view('admin.proposals.proposal_edit', $data);
    }
    public function insert(Request $request)
    {
       
        $date = Carbon::createFromFormat('Y-m-d', $request->date)->format('Y-m-d');
        //echo '<pre>';print_r($request->time);echo '</pre>';exit();
        
        //REMOVE PASSWORD AS SOON AS GET CODE FOR OTP SEND AND LOGIN RELATED
        $userValues = [
            'user_id'=>Auth::guard('admin')->user()->id,
            'client_name' => ($request->client_name != '') ? $request->client_name : NULL,
            'mobile' => $request->mobile ? $request->mobile : NULL,
            'date'=>$request->date != '' ? $date : NULL,
            'time'=>$request->time ? $request->time : NULL,
            'plan_name'=>$request->plan_name ? $request->plan_name : NULL,
            'plan_year'=>$request->plan_year ? $request->plan_year : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        
        $proposal = Proposal::create($userValues);

        $newData =[
            'user_id'=>Auth::guard('admin')->user()->id,
            'client_name' => ($request->client_name != '') ? $request->client_name : NULL,
            'mobile' => $request->mobile ? $request->mobile : NULL,
            'date'=>$request->date != '' ? $date : NULL,
            'time'=>$request->time ? $request->time : NULL,
            'plan_name'=>$request->plan_name ? $request->plan_name : NULL,
            'plan_year'=>$request->plan_year ? $request->plan_year : NULL,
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
            'module'=>'Proposal',
            'message'=>'Proposal newly added.',
            'old_data'=>'',
            'new_data'=> $newDataArr,
            'other_info'=>'',
        ];
        
        AuditLog::create($auditInfo);
       
        return redirect()->route('proposal_admin')->withInput()->withSuccess('Proposal has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Proposal", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/proposals/update/'.$id),'frn_id'=>'frm_proposal');

        $data['proposal'] = Proposal::where('id','=',$id)->limit(1)->first();
        if(!empty($data['proposal'])) {
            return view('admin.proposals.proposal_edit', $data);
        }
        else{
            return redirect('/admin/proposals');
        }
    }
    public function update(Request $request,$id){
      
        $date = Carbon::createFromFormat('Y-m-d', $request->date)->format('Y-m-d');
      
        $oldProposal = Proposal::where('id',$id)->first();
        $oldData =  [
            'user_id'=>Auth::guard('admin')->user()->id,
            'client_name' => ($oldProposal->client_name != '') ? $oldProposal->client_name : NULL,
            'mobile' => $oldProposal->mobile ? $oldProposal->mobile : NULL,
            'date'=>$oldProposal->date != '' ? $date : NULL,
            'time'=>$oldProposal->time ? $oldProposal->time : NULL,
            'plan_name'=>$oldProposal->plan_name ? $oldProposal->plan_name : NULL,
            'plan_year'=>$oldProposal->plan_year ? $oldProposal->plan_year : NULL,
            'created_by'=> $oldProposal->created_by,
            'created_at'=>$oldProposal->created_at
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'user_id'=>Auth::guard('admin')->user()->id,
            'client_name' => ($request->client_name != '') ? $request->client_name : NULL,
            'mobile' => $request->mobile ? $request->mobile : NULL,
            'date'=>$request->date != '' ? $date : NULL,
            'time'=>$request->time ? $request->time : NULL,
            'plan_name'=>$request->plan_name ? $request->plan_name : NULL,
            'plan_year'=>$request->plan_year ? $request->plan_year : NULL,
            'updated_by'=>Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,            
        );
       
        Proposal::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'user_id'=>Auth::guard('admin')->user()->id,
            'client_name' => ($request->client_name != '') ? $request->client_name : NULL,
            'mobile' => $request->mobile ? $request->mobile : NULL,
            'date'=>$request->date != '' ? $date : NULL,
            'time'=>$request->time ? $request->time : NULL,
            'plan_name'=>$request->plan_name ? $request->plan_name : NULL,
            'plan_year'=>$request->plan_year ? $request->plan_year : NULL,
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
            'message' => 'Proposal hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/proposals')->with('success','User has been updated successfully.');
    }
   

}

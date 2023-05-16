<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proposal;
use App\Models\ProposalStatus;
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
    public function proposalStatusList(Request $request){
        $data = array('title'=>"Proposal Status",'main_module'=>'ProposalStatus');

        $data['search'] = $request->input('search');
        $data['results'] = new ProposalStatus;
        
        if($data['search']!=''){
            $data['results'] = $data['results']->where(function($query) use ($data){
                $query->where('status','LIKE','%'.$data['search'].'%');
            });  
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('proposal_statuses');
      
        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.proposals.proposal_status',$data);
    }
    public function add()
    {
        $data = array('title'=>" Add Proposal status",'main_module'=>$this->main_module,'method'=>'Add','action'=>url('admin/proposal-status/insert'),'frn_id'=>'frm_proposal_status'); 
        return view('admin.proposals.proposal_status_edit', $data);
    }
    public function insert(Request $request)
    {
        $proposalstatusValues = [
            'status' => ($request->status != '') ? $request->status : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        
        $proposal = ProposalStatus::create($proposalstatusValues);

        $newData =[
            'status' => ($request->status != '') ? $request->status : NULL,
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
       
        return redirect()->route('proposal_status_admin')->withInput()->withSuccess('Proposal status has been added successfully.');
    }
    public function edit($id){
        $data = array('title'=>" Edit Proposal status", 'main_module'=>$this->main_module,'method'=>'Edit','action'=>url('admin/proposal-status/update/'.$id),'frn_id'=>'frm_proposal_status');

        $data['proposal'] = ProposalStatus::where('id','=',$id)->limit(1)->first();
        if(!empty($data['proposal'])) {
            return view('admin.proposals.proposal_status_edit', $data);
        }
        else{
            return redirect('/admin/proposal_status');
        }
    }
    public function update(Request $request,$id){
      
        $oldProposal = ProposalStatus::where('id',$id)->first();
        $oldData =  [
            'status' => ($oldProposal->status != '') ? $oldProposal->status : NULL,
            'created_at'=>$this->currentDateTime,
            'created_by'=>Auth::guard('admin')->user()->id,
        ];
        $oldDataArr = json_encode($oldData);
        // UPDATE ARRAY
        $update_array = array(
            'status' => ($request->status != '') ? $request->status : NULL,
            'updated_at'=>$this->currentDateTime,
            'updated_by'=>Auth::guard('admin')->user()->id,    
        );
       
        ProposalStatus::where('id','=',$id)
                ->update($update_array);

        $newData =  [
            'status' => ($request->status != '') ? $request->status : NULL,
            'updated_at'=>$this->currentDateTime,
            'updated_by'=>Auth::guard('admin')->user()->id,
        ];

        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime ,
            'ip_address' => \Request::ip(),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Proposal status has been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];
        AuditLog::create($auditInfo);
        return redirect('/admin/proposal-status')->with('success','Proposal status has been updated successfully.');
    }
   

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bugs;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BugReportAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Bug Report';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function index(Request $request){
        $data = array('title'=>"Bug Report",'main_module'=>'Bug Report');

        $data['search'] = $request->input('search');
        $data['results'] = new Bugs;
        
        if($data['search']!=''){
            $data['results'] = $data['results']->whereHas('user',function($query) use ($data){
                $query->where('full_name','LIKE','%'.$data['search'].'%');
            });  
        }
        $data['results'] =  $data['results']->orderBy('id','DESC')->paginate(10);//config('custom_config.settings.admin_pagination_limit')
        $data['tbl'] = Common_function::encrypt('bugs');
      
        $data['results']->appends(['search'=>$data['search']]);
        return view('admin.bugs',$data);
    }
}

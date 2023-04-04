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
}

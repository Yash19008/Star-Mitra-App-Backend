<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;

class VcardController extends Controller
{
    public function index(Request $request,$id,$user_id){
        $user_id = $request->user_id;
        $vcard_id = $request->id;
      
        $data = array('title'=>"Vcard1",'main_module'=>  'Vcard');
        $data['user'] = User::where('id',$user_id)->where('is_active','yes')->first();
        
        if($vcard_id == '1'){
            return view('vcards.vcard1',$data);
        }
        if($vcard_id == '2'){
            return view('vcards.vcard2',$data);
        }
        if($vcard_id == '3'){
            return view('vcards.vcard3',$data);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin\AdminAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OTPController extends Controller
{
    public function index(Request $request){
        //SEND OTP
       $otpsend = 1;
       if($otpsend){
            return view('admin.auth.otp_verification',$data);
       }
        
    }
}

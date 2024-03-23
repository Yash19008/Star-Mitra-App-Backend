<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class webpageController extends Controller
{
    public function index(Request $request)
    {
        $data = array('title'=>"Privacy Policy");
        return view('admin.privacy_policy',$data);
    }

    public function deleteAccount(Request $request)
    {
        $data = array('title'=>"Privacy Policy");
        return view('delete-account',$data);
    }
}

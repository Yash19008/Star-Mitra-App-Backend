<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class webpageController extends Controller
{
    public function index(Request $request)
    {
        $data = array('title' => "Privacy Policy");
        return view('admin.privacy_policy', $data);
    }

    public function deleteAccount()
    {
        $data = array('title' => "Delete Account");
        return view('delete-account', $data);
    }

    public function deleteAccountPost(Request $request)
    {
        $data = array('title' => "Delete Account");

        $validation_array = array(
            'email' => 'required|string',
            'password' => 'required|string',
        );

        $this->validate($request, $validation_array);

        $user = User::where('email_id', '=', $request->email)
            ->orderBy('id', 'DESC')
            ->get();

        $login_date = array(
            'email_id' => $request->email,
            'password' => $request->password,
        );
        // CHECK RECORD
        if ($user->count() > 0) {
            $login_date['id'] = $user[0]->id;
            if (Auth::guard('admin')->attempt($login_date)) {
                User::where('email_id', '=', $request->email)->delete();
                return redirect('/delete-account')
                    ->withSuccess('Your account has been deleted successfully.');
            } else {
                return redirect('/delete-account')
                    ->withErrors('Enter valid password.')->withInput();
            }
        } else {
            return redirect('/delete-account')
                ->withErrors('Account does not exists with given email address and password.')->withInput();
        }
        return view('delete-account', $data);
    }
}

<?php

namespace App\Http\Controllers\Admin\AdminAuth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use App\Models\User;

class LoginAdminController extends Controller
{
    // use AuthenticatesUsers, LogsoutGuard {
    //     LogsoutGuard::logout insteadof AuthenticatesUsers;
    // }

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    public $redirectTo = '/admin/users';

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    protected $maxAttempts;

    protected $decayMinutes;


    public function __construct()
    {        
        $this->middleware('admin.guest', ['except' => 'logout']);     
        $this->maxAttempts  = config('custom_config.maxAttempts');
        $this->decayMinutes = config('custom_config.decayMinutes');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {   
        $data = array('title'=>"Login");
        return view('admin.auth.login', $data);
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
   
    public function login(Request $request){
        
     //print_r($request->all());exit;
        if (Auth::guard('admin')->check()) {
            return redirect('/admin/users');
        }    
        // VALIDATION RULE
        
        $validation_array = array(
            'email' => 'required|string',
            'password' => 'required|string',
        );
        
        // CHECK SERVER SIDE VALIDATION
        $this->validate($request,$validation_array);
          // GET RECORDS RECORDS

        // $user = User::where('email', $request->email)->first();
        
        // if($user){
        //     if(!Hash::check($request->password, $user->password))
        //     {
        //         return redirect('/admin/login')
        //         ->withErrors('Enter valid password.')->withInput();
        //     }
        //     $token = explode('|', $user->createToken('auth_token')->plainTextToken, 2); 
        //     $user->refresh();
        //     $user['token'] = $token[1];
        //     // User::where('id',Auth::guard('admin')->user()->id)->update(['remember_token'=>$token]);
        //     return redirect('/admin/users');
        // }else{
        //     return redirect('/admin/login')
        //         ->withErrors('Account does not exists with given email address and password.')->withInput();
        // }

        $user = User::where('email_id','=',$request->email)
            ->orderBy('id','DESC')
            ->get();

        $login_date = array(
            'email_id' => $request->email,
            'password' => $request->password,
        );
        // CHECK RECORD
        if($user->count()>0){
            $login_date['id'] = $user[0]->id;
           if(Auth::guard('admin')->attempt($login_date)){
            
                if(Auth::guard('admin')->user()->is_active == 'no') { 
                    // DISABLE
                    Auth::guard('admin')->logout();
                    return redirect('/admin/login')
                        ->withErrors('Your account has been disabled by administrator.')
                        ->withInput();
                }
                else{
                    // SUCCESS LOGIN
                   // $token = explode('|', Auth::guard('admin')->user()->createToken('auth_token')->plainTextToken, 2); 
                    //User::where('id',Auth::guard('admin')->user()->id)->update(['session'=>$token]);
                    return redirect('/admin/users');
                }
            }
            else{
                
                // INVALID PASSWORD
                return redirect('/admin/login')
                    ->withErrors('Enter valid password.')->withInput();
            }
        }
        else{
            // NO ACCOUNT EXISTS
            return redirect('/admin/login')
                ->withErrors('Account does not exists with given email address and password.')->withInput();
        }
    }

    public function logoutToPath() {
        return '/admin/login';
    }
    protected function guard()
    {
        return Auth::guard('admin');
    }
    public function logout(Request $request) {        
        Session::flush();
        
        Auth::guard('admin')->logout();

        return redirect('/admin/login');
    }
}

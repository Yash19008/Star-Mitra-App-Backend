<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;

class LoginController extends Controller
{
         /**
     * Create a new AuthController instance.
     *
     * @return void
     */

    public function __construct() {
        // $this->maxAttempts  = config('custom_config.maxAttempts');
        // $this->decayMinutes = config('custom_config.decayMinutes');
       $this->middleware('auth:sanctum', ['except' => ['login', 'register']]);
    }
    
    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResponse($data, $message, $status = 200) 
    {
        $response = [
            'data' => $data,
            'message' => $message
        ];

        return response()->json($response, $status);
    }

    public function sendError($errorData, $message, $status = 500)
    {
        $response = [];
        $response['message'] = $message;
        if (!empty($errorData)) {
            $response['data'] = $errorData;
        }

        return response()->json($response, $status);
    }

    // public function login(LoginRequest $request){
         
    //     //CHECK LOGIN EMAIL AND PASSWORD WITH JWT AUTHENTICATION
    //     $input = $request->only('mobile_number', 'otp');
    //     $input['otp'] = '1234';
    //     $input['password'] = 'admin123';
    //     $user = User::where('mobile_number', $request->mobile)->first();
    //     if(!$user || ($request->otp != $user->otp))
    //     {
    //         return $this->failure('Incorrect Mobile or OTP !', null, 500);
    //     }
    //     $token = explode('|', $user->createToken('auth_token')->plainTextToken, 2);
    //     $user->refresh();
    //     $user['token'] = $token[1];
    //     return $this->success('Login Successully !!', $user, 200);

    // }
    public function login(LoginRequest $request)
    {    
        $user = User::where('mobile_number', $request->mobile_number)->first();
        // $otp = $this->generateOTP();
        // $this->sendOTP($input['mobile'], $otp);
        if($user){
            $token = explode('|', $user->createToken('auth_token')->plainTextToken, 2);
            $user->refresh();
            $user['token'] = $token[1];

            $updateData = ['session' => $user['token']];

            if (!empty($request->firebase_id)) {
                $fcmToken = trim($request->firebase_id);
                $updateData['firebase_id'] = $fcmToken;

                // Multi-device: Upsert device token for this user
                UserDevice::updateOrCreate(
                    ['fcm_token' => $fcmToken],
                    [
                        'user_id' => $user->id,
                        'platform' => $request->input('platform', 'android'),
                        'device_name' => $request->input('device_name'),
                        'last_seen_at' => now(),
                    ]
                );

                // Auto-subscribe token to 'all_users' FCM topic
                try {
                    app(FirebaseService::class)->subscribeTokensToTopic([$fcmToken], 'all_users');
                } catch (\Throwable $e) {
                    Log::warning('FCM topic auto-subscribe failed during login: ' . $e->getMessage());
                }
            }

            User::where('id', $user->id)->update($updateData);
        }
 
        return response()->json(['code' => '1','is_registered'=>$user ? 'true' : 'false','msg' => 'OTP sent successfully.','user'=> $user ? $user : '']);
    }
   
    public function checkSession(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated.',
                'data' => ['is_active' => false]
            ], 401);
        }

        $token = $request->bearerToken();
        // Extract the plain text part of the token if it contains the ID separator '|'
        if (strpos($token, '|') !== false) {
            $token = explode('|', $token, 2)[1];
        }

        if (empty($user->session)) {
            $user->update(['session' => $token]);
        } elseif ($user->session !== $token) {
            return response()->json([
                'status' => 'error',
                'message' => 'You have been logged in from another device.',
                'data' => ['is_active' => false]
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Device session is valid.',
            'data' => ['is_active' => true]
        ], 200);
    }
    
    public function generateNumericOTP($n)
    {

        $generator = "1357902468";
        $result = "";
        for ($i = 1; $i <= $n; $i++) {
            $result .= substr($generator, (rand() % (strlen($generator))), 1);
        }
        return $result;
    }
    public function getOTP(Request $request)
    {
        
        try {
            $mobile = $request->get('mobile');
            $user = User::where('mobile', $mobile)->first();
            if (!$user) {
                return $this->failure('Mobile number not registered !!', null, 500);
            }

            $otp = '1234';//$this->generateNumericOTP(6);
            $message = $otp ;
            $this->sendOTP($mobile, $message);

            $data = [
                "otp" => $otp
            ];
            $user->update($data);
            return $this->success('OTP has been sent !', null);
        } catch (\Exception $e) {
            return $this->failure('Something is Wrong !!', null, 500);
        }
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request) {
        $user = $request->user();
        if ($user) {
            if ($request->filled('firebase_id')) {
                UserDevice::where('user_id', $user->id)
                    ->where('fcm_token', trim($request->firebase_id))
                    ->delete();
            }
            $user->currentAccessToken()->delete();
            $user->update(['session' => null]);
        }
        return response()->json(['message' => 'User successfully signed out']);
    }
    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->createNewToken(auth()->refresh());
    }
    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
  
    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createNewToken($token){
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => auth()->user()
        ]);
    } 
}

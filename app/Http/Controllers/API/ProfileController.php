<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AuditLog;
use Carbon\Carbon;
use App\Http\Requests\ProfileRequest;
use App\Models\Download;
use App\Models\MarketingPoster;
use App\Models\SalesTools;
use App\Models\ServicingTool;
use App\Models\OtherCalculator;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\UserDevice;
use App\Services\FirebaseService;

class ProfileController extends Controller
{
    public function __construct()
    {
        // $this->middleware('admin');
        $this->main_module = 'User';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function update(ProfileRequest $request, $id)
    {
        $oldUser = User::where('id', '=', $id)->first();
        if (!$oldUser) {
            return $this->sendErrorResponse(array('message' => 'User does not exists'));
        }
        $oldData =  [
            'full_name' => ($oldUser->full_name != '') ? $oldUser->full_name : NULL,
            'email_id' => $oldUser->email_id ? $oldUser->email_id : NULL,
            //'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $oldUser->mobile ? $oldUser->mobile : NULL,
            'date_of_birth' => $oldUser->date_of_birth != '' ? $oldUser->date_of_birth : NULL,
            'is_active' => $oldUser->is_active != '' ? $oldUser->is_active : 'yes',
            'address' => $oldUser->address ? $oldUser->address : NULL,
            'gender' => $oldUser->gender,
            'bio' => $oldUser->bio ? $oldUser->bio : NULL,
            'address' => $oldUser->address ? $oldUser->address : NULL,
            'city' => $oldUser->city,
            'state' => $oldUser->state,
            'pincode' => $oldUser->pincode,
            'achievements' => $oldUser->achievements ? $oldUser->achievements : NULL,
            'company_name' => $oldUser->company_name ? $oldUser->company_name : NULL,
            'short_description' => $oldUser->short_description ? $oldUser->short_description : NULL,
            'facebook' => $oldUser->facebook ? $oldUser->facebook : NULL,
            'whatsapp' => $oldUser->whatsapp ? $oldUser->whatsapp : NULL,
            'twitter' => $oldUser->twitter ? $oldUser->twitter : NULL,
            'linkedin' => $oldUser->linkedin ? $oldUser->linkedin : NULL,
            'instagram' => $oldUser->instagram ? $oldUser->instagram : NULL,
            //'created_by' => Auth::user()->id,
        ];
        $oldDataArr = json_encode($oldData);

        $userValues = [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            //  'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile ? $request->mobile : NULL,
            'date_of_birth' => $request->date_of_birth != '' ? $request->date_of_birth : NULL,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'address' => $request->address ? $request->address : NULL,
            'gender' => $request->gender,
            'bio' => $request->bio ? $request->bio : NULL,
            'address' => $request->address ? $request->address : NULL,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'achievements' => $request->achievements ? $request->achievements : NULL,
            'company_name' => $request->company_name ? $request->company_name : NULL,
            'short_description' => $request->short_description ? $request->short_description : NULL,
            'facebook' => $request->facebook ? $request->facebook : NULL,
            'whatsapp' => $request->whatsapp ? $request->whatsapp : NULL,
            'twitter' => $request->twitter ? $request->twitter : NULL,
            'linkedin' => $request->linkedin ? $request->linkedin : NULL,
            'instagram' => $request->instagram ? $request->instagram : NULL,
            //'updated_by' => Auth::user()->id,
        ];
        $photo = $request->photo;
        $company_logo = $request->company_logo;

        if ($photo) {
            $fileNamePhoto = time() . '_' . $photo->getClientOriginalName();

            $filePath = $photo->storeAs('uploads/users', $fileNamePhoto, 'public');
            // $fileModel->save();

            $userValues['photo'] = $fileNamePhoto;
        }
        if ($company_logo) {
            $fileNamePhotoLogo = time() . '_' . $company_logo->getClientOriginalName();

            $filePath = $company_logo->storeAs('uploads/users', $fileNamePhotoLogo, 'public');
            // $fileModel->save();

            $userValues['company_logo'] = $fileNamePhotoLogo;
        }
        User::where('id', '=', $id)->update($userValues);

        $newData =  [
            'full_name' => ($request->full_name != '') ? $request->full_name : NULL,
            'email_id' => $request->email_id ? $request->email_id : NULL,
            //'password' =>'$2y$10$Q1rhcNaM2JpNNTexJdgPh./X9rkdTI05CqujPK4vMgt3pAWxSPlJ6',
            'mobile_number' => $request->mobile ? $request->mobile : NULL,
            'date_of_birth' => $request->date_of_birth != '' ? $request->date_of_birth : NULL,
            'is_active' => $request->is_active != '' ? $request->is_active : 'yes',
            'address' => $request->address ? $request->address : NULL,
            'gender' => $request->gender,
            'bio' => $request->bio ? $request->bio : NULL,
            'address' => $request->address ? $request->address : NULL,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'achievements' => $request->achievements ? $request->achievements : NULL,
            'company_name' => $request->company_name ? $request->company_name : NULL,
            'photo' => $request->photo ? $fileNamePhoto : NULL,
            'company_logo' => $request->company_logo ? $fileNamePhotoLogo : NULL,
            //'updated_by' => Auth::user()->id,
        ];

        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => '1', //Auth::user()->id,
            'timestamp' =>  $this->currentDateTime,
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Profile hase been updated',
            'old_data' => $oldDataArr,
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);
        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => 'Profile has been updated',
            'profileId' => $id,
        ));
    }
    public function show($id)
    {
        try {
            $profile = User::findOrFail($id);

            $isDownloadHasNew = Download::where('is_new', 'true')->where('is_new_expiry', '>', Carbon::now()->toDateTimeString())->exists();
            $isServicingHasNew = ServicingTool::where('is_new', 'true')->where('is_new_expiry', '>', Carbon::now()->toDateTimeString())->exists();
            $isSalesHasNew = SalesTools::where('is_new', 'true')->where('is_new_expiry', '>', Carbon::now()->toDateTimeString())->exists();
            $isMarketingHasNew = MarketingPoster::where('is_new', 'true')->where('is_new_expiry', '>', Carbon::now()->toDateTimeString())->exists();
            $isOtherCalculatorsHasNew = OtherCalculator::where('is_new', 'true')->where('is_new_expiry', '>', Carbon::now()->toDateTimeString())->exists();

            $array = array(
                'id' => $profile->id,
                'full_name' => $profile->full_name,
                'company_name' => $profile->company_name,
                'email_id' => $profile->email_id,
                'firebase_id' => $profile->firebase_id,
                'mobile_number' => $profile->mobile_number,
                'date_of_birth' => $profile->date_of_birth,
                'address' => $profile->address,
                'city' => $profile->city ? $profile->city : NULL,
                'state' => $profile->state ? $profile->state : NULL,
                'pincode' => $profile->pincode ? $profile->pincode : NULL,
                'user_level' => $profile->user_level,
                'bio' => $profile->bio,
                'achievements' => $profile->achievements,
                'facebook' => $profile->facebook,
                'instagram' => $profile->instagram,
                'whatsapp' => $profile->whatsapp,
                'twitter' => $profile->twitter,
                'linkedin' => $profile->linkedin,
                'company_logo' => $profile->company_logo ? asset('storage/uploads/users/' . $profile->company_logo) : '',
                'photo' => $profile->photo ? asset('storage/uploads/users/' . $profile->photo) : '',
                'is_active' => $profile->is_active,
                'is_download_new' => $isDownloadHasNew,
                'is_servicing_new' => $isServicingHasNew,
                'is_sales_new' => $isSalesHasNew,
                'is_marketing_new' => $isMarketingHasNew,
                'is_other_calculators_new' => $isOtherCalculatorsHasNew,
                'trial_activated_at' => $profile->trial_activated_at ? Carbon::parse($profile->trial_activated_at)->toDateTimeString() : null,
                'trial_expires_at' => $profile->trial_expires_at ? Carbon::parse($profile->trial_expires_at)->toDateTimeString() : null,
                'is_trial_active' => $profile->is_trial_active,
                'created_by' => $profile->created_by,
                'created_at' => $profile->created_at
            );

            return $this->sendSuccessResponse($array);
            //return $this->success('Profile Details', $profile, 200);
        } catch (\Exception $e) {
            return $this->failure('Opps! Profile not found', null, 404);
        }
    }

    public function me(Request $request)
    {
        return $this->show(Auth::id());
    }

    public function setUserVersion(Request $request)
    {
        try {
            User::where('id', '=', Auth::user()->id)->update(['app_version' => $request->app_version, 'last_login' => Carbon::now()->toDateTimeString()]);
            return $this->sendPostSuccessResponse(array(
                'message' => 'App version of user has been updated'
            ));
        } catch (\Exception $e) {
            return $this->failure('Opps! Profile not found', null, 404);
        }
    }
    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'firebase_id' => 'required|string',
            'platform' => 'nullable|string|max:50',
            'device_name' => 'nullable|string|max:150',
        ]);

        try {
            $user = Auth::user();
            $token = trim($request->firebase_id);

            // Multi-device: Upsert device token for this user
            UserDevice::updateOrCreate(
                ['fcm_token' => $token],
                [
                    'user_id' => $user->id,
                    'platform' => $request->input('platform', 'android'),
                    'device_name' => $request->input('device_name'),
                    'last_seen_at' => now(),
                ]
            );

            // Backward compatibility: keep latest token on users record
            User::where('id', $user->id)->update(['firebase_id' => $token]);

            // Auto-subscribe token to 'all_users' FCM topic
            try {
                app(FirebaseService::class)->subscribeTokensToTopic([$token], 'all_users');
            } catch (\Throwable $e) {
                Log::warning('FCM topic auto-subscribe failed in updateFcmToken: ' . $e->getMessage());
            }
            
            return response()->json([
                'status' => 'success',
                'message' => 'FCM Token updated successfully',
                'code' => '1'
            ], 200);
        } catch (\Exception $e) {
            Log::error('updateFcmToken error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update FCM token',
                'code' => '0'
            ], 500);
        }
    }
}

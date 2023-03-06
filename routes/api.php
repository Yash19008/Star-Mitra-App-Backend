<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Auth\LoginController as LoginController;
use App\Http\Controllers\API\Auth\RegisterController as RegisterController;
use App\Http\Controllers\API\Auth\LogoutController as LogoutController;
use App\Http\Controllers\API\DownloadController as DownloadController;
use App\Http\Controllers\API\MarketingController as MarketingController;
use App\Http\Controllers\API\ProposalController as ProposalController;
use App\Http\Controllers\API\ProfileController as ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
 
Route::group(['middleware' => 'apikey'], function () {
    // Route::get('get-otp', [LoginController::class, 'getOTP']);
      
    Route::post('login', [LoginController::class,'login']);//LOGIN 
    Route::post('register', [RegisterController::class,'index']);//REGISTER 
   
   // Route::middleware('auth:sanctum')->group( function () {
        Route::post('logout', [LoginController::class,'logout']);
        /* USER API */
        // Route::get('user', [UserController::class, 'index']);
        // Route::get('search_users/{any}', [UserController::class,'search_user']);
        // Route::get('user/{id}', [UserController::class, 'show']);
        // Route::post('user', [UserController::class, 'store']);
        // Route::put('user/{id}', [UserController::class, 'update']);
        // Route::get('users', [UserController::class, 'all']);

        /* DOWNLOAD API */
        Route::get('download-category', [DownloadController::class, 'all']);
        Route::get('download-category-active', [DownloadController::class, 'activeDownloadCategory']);
        Route::get('downloads-categorywise/{any}', [DownloadController::class, 'categoryWiseDownload']);

        /* MARKETING API */
        Route::get('marketing-category', [MarketingController::class, 'all']);
        Route::get('marketing-category-active', [MarketingController::class, 'activeMarketingCategory']);
        Route::get('marketing-categorywise/{any}', [MarketingController::class, 'categoryWiseMarketing']);

        /* PROPOSAL API */
        Route::get('proposals', [ProposalController::class, 'index']);
        Route::post('proposal-add', [ProposalController::class, 'store']);
        Route::delete('proposal-delete/{any}', [ProposalController::class,'destroy']);

         /* PROFILE API */
         Route::post('profile-update/{any}', [ProfileController::class, 'update']);
         Route::get('profile-show/{any}', [ProfileController::class, 'show']);

         Route::post('proposal-add', [ProposalController::class, 'store']);
         Route::delete('proposal-delete/{any}', [ProposalController::class,'destroy']);
    
    //});
});
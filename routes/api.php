<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Auth\LoginController as LoginController;
use App\Http\Controllers\API\Auth\RegisterController as RegisterController;
use App\Http\Controllers\API\Auth\LogoutController as LogoutController;
use App\Http\Controllers\API\UserController as UserController;
use App\Http\Controllers\API\Masters\ParameterMasterController as ParameterMasterController;
use App\Http\Controllers\API\Masters\PlanMasterController as PlanMasterController;
use App\Http\Controllers\API\Masters\SumAssuredMasterController as SumAssuredMasterController;
use App\Http\Controllers\API\Masters\ImportExcelController as ImportExcelController;
use App\Http\Controllers\API\Masters\EntryAgeMasterController as EntryAgeMasterController;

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
    Route::get('get-otp', [LoginController::class, 'getOTP']);
    Route::post('login', [LoginController::class,'login']);//LOGIN 
    Route::post('register', [RegisterController::class,'index']);//REGISTER 
   
    Route::middleware('auth:sanctum')->group( function () {
        Route::post('logout', [LoginController::class,'logout']);
        /* USER API */
        Route::get('user', [UserController::class, 'index']);
        Route::get('search_users/{any}', [UserController::class,'search_user']);
        Route::get('user/{id}', [UserController::class, 'show']);
        Route::post('user', [UserController::class, 'store']);
        Route::put('user/{id}', [UserController::class, 'update']);
        Route::get('users', [UserController::class, 'all']);

        /* PARAMETER API */
        Route::get('parameter', [ParameterMasterController::class, 'index']);
        Route::get('parameter/{id}', [ParameterMasterController::class, 'show']);
        Route::post('parameter', [ParameterMasterController::class, 'store']);
        Route::put('parameter/{id}', [ParameterMasterController::class, 'update']);
        Route::delete('parameter/{id}', [ParameterMasterController::class, 'destroy']);
        Route::get('parameters', [ParameterMasterController::class, 'all']);

        /* PLAN API */
        Route::get('plan', [PlanMasterController::class, 'index']);
        Route::get('plan/{id}', [PlanMasterController::class, 'show']);
        Route::post('plan', [PlanMasterController::class, 'store']);
        Route::put('plan/{id}', [PlanMasterController::class, 'update']);
        Route::delete('plan/{id}', [PlanMasterController::class, 'destroy']);
        Route::get('plans', [PlanMasterController::class, 'all']);
        
        /* SUM ASSURED API */
        Route::get('sum-assured', [SumAssuredMasterController::class, 'index']);
        Route::get('sum-assured/{id}', [SumAssuredMasterController::class, 'show']);
        Route::post('sum-assured', [SumAssuredMasterController::class, 'store']);
        Route::put('sum-assured/{id}', [SumAssuredMasterController::class, 'update']);
        Route::delete('sum-assured/{id}', [SumAssuredMasterController::class, 'destroy']);
        Route::get('sum-assureds', [SumAssuredMasterController::class, 'all']);

        /* PREMIUM API */
        Route::post('/import_excel/import', [ImportExcelController::class, 'import']);

        /* ENTRY AGE MASTER API */
        Route::get('entry-age', [EntryAgeMasterController::class, 'index']);
        Route::get('entry-age/{id}', [EntryAgeMasterController::class, 'show']);
        Route::post('entry-age', [EntryAgeMasterController::class, 'store']);
        Route::put('entry-age/{id}', [EntryAgeMasterController::class, 'update']);
        Route::delete('entry-age/{id}', [EntryAgeMasterController::class, 'destroy']);
        Route::get('entry-ages', [EntryAgeMasterController::class, 'all']);
        
    });
});
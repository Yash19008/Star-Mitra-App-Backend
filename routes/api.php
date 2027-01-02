<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Auth\LoginController as LoginController;
use App\Http\Controllers\API\Auth\RegisterController as RegisterController;
use App\Http\Controllers\API\Auth\LogoutController as LogoutController;
use App\Http\Controllers\API\DownloadController as DownloadController;
use App\Http\Controllers\API\MarketingController as MarketingController;

use App\Http\Controllers\API\MarketingVideoApiController as MarketingVideoApiController;
use App\Http\Controllers\API\ProposalController as ProposalController;
use App\Http\Controllers\API\ProfileController as ProfileController;
use App\Http\Controllers\API\SalesToolsController as SalesToolsController;
use App\Http\Controllers\API\BugsReportController as BugsReportController;
use App\Http\Controllers\API\HelpController as HelpController;
use App\Http\Controllers\API\SliderController as SliderController;
use App\Http\Controllers\API\ServicingToolController as ServicingToolController;
use App\Http\Controllers\API\OtherCalculatorsController as OtherCalculatorsController;

use App\Http\Controllers\API\ContentTypeApiController as ContentTypeApiController;
use App\Http\Controllers\API\AppActivityController as AppActivityController;
use App\Http\Controllers\API\MediclaimCalculatorApiController;
use App\Http\Controllers\API\SettingsController;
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
   
    Route::middleware('auth:sanctum')->group( function () {
        Route::post('logout', [LoginController::class,'logout']);
        Route::get('check-session', [LoginController::class, 'checkSession']);

        /* DOWNLOAD API */
        Route::get('download-category', [DownloadController::class, 'all']);
        Route::get('download-category-active', [DownloadController::class, 'activeDownloadCategory']);
        Route::get('downloads-categorywise/{any}', [DownloadController::class, 'categoryWiseDownload']);

        /* MARKETING API */
        Route::get('marketing-category', [MarketingController::class, 'all']);
        Route::get('marketing-category-active', [MarketingController::class, 'activeMarketingCategory']);
        Route::get('marketing-categorywise/{any}', [MarketingController::class, 'categoryWiseMarketing']);

        /* MARKETING VIDEO API */
        Route::get('marketing-video-category', [MarketingVideoApiController::class, 'all']);
        Route::get('marketing-video-category-active', [MarketingVideoApiController::class, 'activeCategories']);
        Route::get('marketing-video-categorywise/{any}', [MarketingVideoApiController::class, 'categoryWiseVideos']);

        
         /* PROFILE API */
         Route::post('profile-update/{any}', [ProfileController::class, 'update']);
         Route::get('profile-show/{any}', [ProfileController::class, 'show']);
         Route::get('user', [ProfileController::class, 'me']);
         Route::get('profile', [ProfileController::class, 'me']);
         Route::post('activate-trial', [\App\Http\Controllers\API\TrialController::class, 'activate']);
         Route::post('set-user-version', [ProfileController::class, 'setUserVersion']);
         Route::post('update-fcm-token', [ProfileController::class, 'updateFcmToken']);

        /* PROPOSAL API */
        Route::get('proposals/{any}', [ProposalController::class, 'index']);
        Route::post('proposal-add', [ProposalController::class, 'store']);
        Route::delete('proposal-delete/{any}', [ProposalController::class,'destroy']);
         Route::get('proposal-status-all', [ProposalController::class, 'fullListProposalStatus']);
         Route::post('change-proposal-status', [ProposalController::class, 'changeProposalstatus']);

         /* POPUP API */
         Route::get('active-popups', [\App\Http\Controllers\API\PopupApiController::class, 'getActivePopups']);
         Route::post('mark-popup-viewed', [\App\Http\Controllers\API\PopupApiController::class, 'markViewed']);
         
         /* REMINDERS API */
         Route::get('reminders', [\App\Http\Controllers\API\ReminderController::class, 'index']);
         Route::get('reminder-counts', [\App\Http\Controllers\API\ReminderController::class, 'counts']);
         Route::post('reminder-add', [\App\Http\Controllers\API\ReminderController::class, 'store']);
         Route::post('reminder-update/{id}', [\App\Http\Controllers\API\ReminderController::class, 'update']);
         Route::post('reminder-change-status/{id}', [\App\Http\Controllers\API\ReminderController::class, 'changeStatus']);
         Route::delete('reminder-delete/{id}', [\App\Http\Controllers\API\ReminderController::class, 'destroy']);

        /* SALES TOOLS API */
        Route::get('sales-tools-category', [SalesToolsController::class, 'all']);
        Route::get('sales-tools-category-active', [SalesToolsController::class, 'activeSalesToolCategory']);
        Route::get('sales-tools-categorywise/{any}', [SalesToolsController::class, 'categoryWiseSalesTool']);

          /* BUG API */
        Route::post('bugs-report', [BugsReportController::class, 'store']);

        Route::get('help-category', [HelpController::class, 'all']);
        Route::get('help-active', [HelpController::class, 'activeHelpCategory']);
        Route::get('help-helpwise/{any}', [HelpController::class, 'categoryWiseHelp']);

        /* SLIDERS RELATED APIS */
        Route::get('top-sliders', [SliderController::class, 'sliders']);
        Route::get('bottom-sliders', [SliderController::class, 'bottom_sliders']);

        /* SERVICING TOOLS API */
        Route::get('servicing-tools-category', [ServicingToolController::class, 'all']);
        Route::get('servicing-tools-category-active', [ServicingToolController::class, 'activeServicingToolCategory']);
        Route::get('servicing-tools-categorywise/{any}', [ServicingToolController::class, 'categoryWiseServicingTool']);

        /* OTHER CALCULATORS API */
        Route::get('other-calculators-category', [OtherCalculatorsController::class, 'all']);
        Route::get('other-calculators-category-active', [OtherCalculatorsController::class, 'activeOtherCalculatorCategory']);
        Route::get('other-calculators-categorywise/{any}', [OtherCalculatorsController::class, 'categoryWiseOtherCalculator']);
        Route::get('other-calculators-by-content-type/{slug}', [OtherCalculatorsController::class, 'byContentTypeSlug']);
        Route::get('other-calculators', [OtherCalculatorsController::class, 'byContentTypeSlug']);

        /* CONTENT TYPES API */
        Route::get('content-types', [ContentTypeApiController::class, 'index']);
        Route::get('content-types/{slug}', [ContentTypeApiController::class, 'show']);

        /* PLANS MASTER API */
        Route::get('plans', [\App\Http\Controllers\API\PlanController::class, 'getPlans']);
        Route::get('plans/{id}', [\App\Http\Controllers\API\PlanController::class, 'getPlan']);
        Route::get('plan-variants/{plan_id}', [\App\Http\Controllers\API\PlanController::class, 'getPlanVariants']);

        /* APP ACTIVITY LOGGING */
        Route::post('log-activity', [AppActivityController::class, 'log']);

        /* MEDICLAIM CALCULATOR CONFIGURATION API */
        Route::prefix('mediclaim-calculators')->group(function () {
            Route::get('categories', [MediclaimCalculatorApiController::class, 'getCategories']);
            Route::get('categories/{id}', [MediclaimCalculatorApiController::class, 'getCategory']);
            Route::get('categories/{id}/products', [MediclaimCalculatorApiController::class, 'getCategoryProducts']);
            Route::get('products', [MediclaimCalculatorApiController::class, 'getProducts']);
            Route::get('products/{identifier}', [MediclaimCalculatorApiController::class, 'getProduct']);
        });

        /* CALCULATOR SETTINGS API */
        Route::get('calculator-settings', [SettingsController::class, 'getCalculatorSettings']);
    });

    Route::get('get-settings', [SettingsController::class,'get_settings']);
});
Route::get('set-android-version', [SettingsController::class, 'set_android_version']);
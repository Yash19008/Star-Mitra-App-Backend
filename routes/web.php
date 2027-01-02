<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AjaxStatusController;
use App\Http\Controllers\Admin\AdminAuth\LoginAdminController;
use App\Http\Controllers\Admin\AdminAuth\ForgotPasswordAdminController;
use App\Http\Controllers\Admin\AdminAuth\SignUpAdminController;
use App\Http\Controllers\Admin\AdminAuth\ResetPasswordAdminController;
use App\Http\Controllers\Admin\Auth\UserAdminController;
use App\Http\Controllers\Admin\ProposalController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\MarketingAdminController;

use App\Http\Controllers\Admin\MarketingVideoAdminController;
use App\Http\Controllers\Admin\AjaxdeleteController;
use App\Http\Controllers\VcardController;
use App\Http\Controllers\Admin\SliderAdminController;
use App\Http\Controllers\Admin\ProfileAdminController;
use App\Http\Controllers\Admin\SalesToolsController;
use App\Http\Controllers\webpageController;
use App\Http\Controllers\Admin\HelpAdminController;
use App\Http\Controllers\Admin\BugReportAdminController;
use App\Http\Controllers\Admin\ServicingToolAdminController;
use App\Http\Controllers\Admin\PopupController as AdminPopupController;
use App\Http\Controllers\Admin\PushNotificationController;
use App\Http\Controllers\Admin\SliderBottomController;
use App\Http\Controllers\Admin\OtherCalculatorsController;

use App\Http\Controllers\Admin\ContentTypeController;
use App\Http\Controllers\Admin\AppUsageController;
use App\Http\Controllers\Admin\MediclaimCalculatorCategoryController;
use App\Http\Controllers\Admin\MediclaimCalculatorProductController;
use App\Http\Controllers\Admin\CalculatorSettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [LoginAdminController::class,'showLoginForm'])->name('login_admin.showform');
Route::get('/vcards/{id}/{user_id}', [VcardController::class,'index'])->name('vcard');
Route::get('/vcards/{id}/{user_id}/pdf', [VcardController::class,'pdf'])->name('vcard_pdf');
Route::get('/privacy-policy', [webpageController::class,'index'])->name('privacy_policy');
Route::get('/delete-account', [webpageController::class,'deleteAccount'])->name('delete_account');
Route::post('/delete-account', [webpageController::class,'deleteAccountPost']);
Route::group(['prefix' => 'admin'], function () {
    Route::get('/', [LoginAdminController::class,'showLoginForm'])->name('show_login');
    Route::get('/login', [LoginAdminController::class,'showLoginForm'])->name('login_admin.login');
    Route::post('/login', [LoginAdminController::class,'login']);
    Route::post('/logout', [LoginAdminController::class,'logout'])->name('logoutadmin');
    Route::get('/password/reset', [ForgotPasswordAdminController::class,'showLinkRequestForm'])->name('forgotpassword_admin.reset');
    Route::post('/password/email', [ForgotPasswordAdminController::class,'sendResetLinkEmail'])->name('forgotpassword_admin.email');

    Route::get('/password/reset/{token}', [ResetPasswordAdminController::class,'showResetForm']);
    Route::post('/password/reset/{any}', [ResetPasswordAdminController::class,'reset']);
    // Admin Guest Routes
    // Authenticated users
    Route::group(['middleware'=>'verifyAdminUser'], function(){
        Route::post('/status',[AjaxstatusController::class,'index'])->name('status');

        Route::post('/status-paid',[AjaxStatusController::class,'togglePaidStatus'])->name('status.paid');
        Route::post('/delete',[AjaxdeleteController::class,'index'])->name('delete');

        // Route::get('/profile',[ProfileController::class,'index'])->name('profile');
        // Route::post('/profile/update',[ProfileController::class,'update'])->name('profile.update');  

        Route::get('/change-password',[ProfileAdminController::class,'index'])->name('change_pass');
        Route::post('/change-password/update',[ProfileAdminController::class,'update'])->name('change_pass.update');  
        /********************USERS********************/
        Route::get('/users',[UserAdminController::class,'index'])->name('user_admin');
        Route::get('/users/add',[UserAdminController::class,'add'])->name('user_admin.add');
        Route::post('/users/insert',[UserAdminController::class,'insert'])->name('user_admin.insert');
        Route::get('/users/edit/{any}',[UserAdminController::class,'edit'])->name('user_admin.edit');
        Route::post('/users/update/{any}',[UserAdminController::class,'update'])->name('user_admin.update');
        Route::get('/users/information/{any}',[UserAdminController::class,'UserInfo'])->name('user_admin.information');
        Route::get('/export-users',[UserAdminController::class,'exportUsers'])->name('export_excel_user');

        /********************PROPOSALS********************/
        Route::get('/proposals',[ProposalController::class,'index'])->name('proposal_admin');
        Route::get('/proposals/add',[ProposalController::class,'add'])->name('proposal_admin.add');
        Route::post('/proposals/insert',[ProposalController::class,'insert'])->name('proposal_admin.insert');
        Route::get('/proposals/edit/{any}',[ProposalController::class,'edit'])->name('proposal_admin.edit');
        Route::post('/proposals/update/{any}',[ProposalController::class,'update'])->name('proposal_admin.update');
        // Route::get('/proposals/information/{any}',[ProposalController::class,'proposalInfo'])->name('proposal_admin.information');

        /********************DOWNLOADS********************/
        Route::get('/downloads',[DownloadController::class,'index'])->name('download_admin');
        Route::get('/downloads/add',[DownloadController::class,'add'])->name('download_admin.add');
        Route::post('/downloads/insert',[DownloadController::class,'insert'])->name('download_admin.insert');
        Route::get('/downloads/edit/{any}',[DownloadController::class,'edit'])->name('download_admin.edit');
        Route::post('/downloads/update/{any}',[DownloadController::class,'update'])->name('download_admin.update');
        Route::get('/downloads/information/{any}',[DownloadController::class,'proposalInfo'])->name('download_admin.information');

        Route::get('/download-cat',[DownloadController::class,'download_cat_list'])->name('download_cat_admin');
        Route::get('/download-cat/add',[DownloadController::class,'download_cat_add'])->name('download_cat_admin.add');
        Route::post('/download-cat/insert',[DownloadController::class,'download_cat_insert'])->name('download_cat_admin.insert');
        Route::get('/download-cat/edit/{any}',[DownloadController::class,'download_cat_edit'])->name('download_cat_admin.edit');
        Route::post('/download-cat/update/{any}',[DownloadController::class,'download_cat_update'])->name('download_cat_admin.update');
        
        /********************MARKETING POSTERS********************/
        Route::get('/marketing-posters',[MarketingAdminController::class,'index'])->name('marketing_admin');
        Route::get('/marketing-posters/add',[MarketingAdminController::class,'add'])->name('marketing_admin.add');
        Route::post('/marketing-posters/insert',[MarketingAdminController::class,'insert'])->name('marketing_admin.insert');
        Route::get('/marketing-posters/edit/{any}',[MarketingAdminController::class,'edit'])->name('marketing_admin.edit');
        Route::post('/marketing-posters/update/{any}',[MarketingAdminController::class,'update'])->name('marketing_admin.update');
        Route::get('/marketing-posters/information/{any}',[MarketingAdminController::class,'proposalInfo'])->name('marketing_admin.information');


        Route::get('/marketing-cat',[MarketingAdminController::class,'marketing_cat_list'])->name('marketing_cat_admin');
        Route::get('/marketing-cat/add',[MarketingAdminController::class,'marketing_cat_add'])->name('marketing_cat_admin.add');
        Route::post('/marketing-cat/insert',[MarketingAdminController::class,'marketing_cat_insert'])->name('marketing_cat_admin.insert');
        Route::get('/marketing-cat/edit/{any}',[MarketingAdminController::class,'marketing_cat_edit'])->name('marketing_cat_admin.edit');
        Route::post('/marketing-cat/update/{any}',[MarketingAdminController::class,'marketing_cat_update'])->name('marketing_cat_admin.update');

        /********************MARKETING VIDEOS********************/
        Route::get('/marketing-videos',[MarketingVideoAdminController::class,'index'])->name('marketing_videos_admin');
        Route::get('/marketing-videos/add',[MarketingVideoAdminController::class,'add'])->name('marketing_videos_admin.add');
        Route::post('/marketing-videos/insert',[MarketingVideoAdminController::class,'insert'])->name('marketing_videos_admin.insert');
        Route::get('/marketing-videos/edit/{any}',[MarketingVideoAdminController::class,'edit'])->name('marketing_videos_admin.edit');
        Route::post('/marketing-videos/update/{any}',[MarketingVideoAdminController::class,'update'])->name('marketing_videos_admin.update');

        Route::get('/marketing-video-cat',[MarketingVideoAdminController::class,'category_list'])->name('marketing_video_cat_admin');
        Route::get('/marketing-video-cat/add',[MarketingVideoAdminController::class,'category_add'])->name('marketing_video_cat_admin.add');
        Route::post('/marketing-video-cat/insert',[MarketingVideoAdminController::class,'category_insert'])->name('marketing_video_cat_admin.insert');
        Route::get('/marketing-video-cat/edit/{any}',[MarketingVideoAdminController::class,'category_edit'])->name('marketing_video_cat_admin.edit');
        Route::post('/marketing-video-cat/update/{any}',[MarketingVideoAdminController::class,'category_update'])->name('marketing_video_cat_admin.update');

        /********************TOP SLIDERS********************/
        Route::get('/sliders',[SliderAdminController::class,'index'])->name('slider_admin');
        Route::get('/sliders/add',[SliderAdminController::class,'add'])->name('slider_admin.add');
        Route::post('/sliders/insert',[SliderAdminController::class,'insert'])->name('slider_admin.insert');
        Route::get('/sliders/edit/{any}',[SliderAdminController::class,'edit'])->name('slider_admin.edit');
        Route::post('/sliders/update/{any}',[SliderAdminController::class,'update'])->name('slider_admin.update');

        /********************BOTTOM SLIDERS********************/
        Route::get('/bottom-sliders',[SliderBottomController::class,'index'])->name('bottom_slider_admin');
        Route::get('/bottom-sliders/add',[SliderBottomController::class,'add'])->name('bottom_slider_admin.add');
        Route::post('/bottom-sliders/insert',[SliderBottomController::class,'insert'])->name('bottom_slider_admin.insert');
        Route::get('/bottom-sliders/edit/{any}',[SliderBottomController::class,'edit'])->name('bottom_slider_admin.edit');
        Route::post('/bottom-sliders/update/{any}',[SliderBottomController::class,'update'])->name('bottom_slider_admin.update');
        
        /********************SALES TOOLS********************/
        Route::get('/sales-tools',[SalesToolsController::class,'index'])->name('sales_admin');
        Route::get('/sales-tools/add',[SalesToolsController::class,'add'])->name('sales_admin.add');
        Route::post('/sales-tools/insert',[SalesToolsController::class,'insert'])->name('sales_admin.insert');
        Route::get('/sales-tools/edit/{any}',[SalesToolsController::class,'edit'])->name('sales_admin.edit');
        Route::post('/sales-tools/update/{any}',[SalesToolsController::class,'update'])->name('sales_admin.update');
        Route::get('/sales-tools/information/{any}',[SalesToolsController::class,'proposalInfo'])->name('sales_admin.information');


        Route::get('/sales-tools-cat',[SalesToolsController::class,'sales_admin_list'])->name('sales_cat_admin');
        Route::get('/sales-tools-cat/add',[SalesToolsController::class,'sales_admin_add'])->name('sales_cat_admin.add');
        Route::post('/sales-tools-cat/insert',[SalesToolsController::class,'sales_admin_insert'])->name('sales_cat_admin.insert');
        Route::get('/sales-tools-cat/edit/{any}',[SalesToolsController::class,'sales_admin_edit'])->name('sales_cat_admin.edit');
        Route::post('/sales-tools-cat/update/{any}',[SalesToolsController::class,'sales_admin_update'])->name('sales_cat_admin.update');

        Route::get('/help-cat',[HelpAdminController::class,'help_admin_list'])->name('help_admin_cat');
        Route::get('/help-cat/add',[HelpAdminController::class,'help_admin_add'])->name('help_admin_cat.add');
        Route::post('/help-cat/insert',[HelpAdminController::class,'help_admin_insert'])->name('help_admin_cat.insert');
        Route::get('/help-cat/edit/{any}',[HelpAdminController::class,'help_admin_edit'])->name('help_admin_cat.edit');
        Route::post('/help-cat/update/{any}',[HelpAdminController::class,'help_admin_update'])->name('help_admin_cat.update');

        Route::get('/helps',[HelpAdminController::class,'index'])->name('help_admin');
        Route::get('/helps/add',[HelpAdminController::class,'add'])->name('help_admin.add');
        Route::post('/helps/insert',[HelpAdminController::class,'insert'])->name('help_admin.insert');
        Route::get('/helps/edit/{any}',[HelpAdminController::class,'edit'])->name('help_admin.edit');
        Route::post('/helps/update/{any}',[HelpAdminController::class,'update'])->name('help_admin.update');
        Route::get('/helps/information/{any}',[HelpAdminController::class,'proposalInfo'])->name('help_admin.information');

        Route::get('/bugs-reports',[BugReportAdminController::class,'index'])->name('bugs_admin');

        //PROPOSAL STATUS MODULE
        Route::get('/proposal-status',[ProposalController::class,'proposalStatusList'])->name('proposal_status_admin');
        Route::get('/proposal-status/add',[ProposalController::class,'add'])->name('proposal_status_admin.add');
        Route::post('/proposal-status/insert',[ProposalController::class,'insert'])->name('proposal_status_admin.insert');
        Route::get('/proposal-status/edit/{any}',[ProposalController::class,'edit'])->name('proposal_status_admin.edit');
        Route::post('/proposal-status/update/{any}',[ProposalController::class,'update'])->name('proposal_status_admin.update');

        /********************SERVICING TOOLS********************/
        Route::get('/servicing-tools',[ServicingToolAdminController::class,'index'])->name('servicing_admin');
        Route::get('/servicing-tools/add',[ServicingToolAdminController::class,'add'])->name('servicing_admin.add');
        Route::post('/servicing-tools/insert',[ServicingToolAdminController::class,'insert'])->name('servicing_admin.insert');
        Route::get('/servicing-tools/edit/{any}',[ServicingToolAdminController::class,'edit'])->name('servicing_admin.edit');
        Route::post('/servicing-tools/update/{any}',[ServicingToolAdminController::class,'update'])->name('servicing_admin.update');
        Route::get('/servicing-tools/information/{any}',[ServicingToolAdminController::class,'proposalInfo'])->name('servicing_admin.information');


        Route::get('/servicing-tools-cat',[ServicingToolAdminController::class,'servicing_admin_list'])->name('servicing_cat_admin');
        Route::get('/servicing-tools-cat/add',[ServicingToolAdminController::class,'servicing_admin_add'])->name('servicing_cat_admin.add');
        Route::post('/servicing-tools-cat/insert',[ServicingToolAdminController::class,'servicing_admin_insert'])->name('servicing_cat_admin.insert');
        Route::get('/servicing-tools-cat/edit/{any}',[ServicingToolAdminController::class,'servicing_admin_edit'])->name('servicing_cat_admin.edit');
        Route::post('/servicing-tools-cat/update/{any}',[ServicingToolAdminController::class,'servicing_admin_update'])->name('servicing_cat_admin.update');

        /********************OTHER CALCULATORS********************/
        Route::get('/other-calculators',[OtherCalculatorsController::class,'index'])->name('other_calculators_admin');
        Route::get('/other-calculators/add',[OtherCalculatorsController::class,'add'])->name('other_calculators_admin.add');
        Route::post('/other-calculators/insert',[OtherCalculatorsController::class,'insert'])->name('other_calculators_admin.insert');
        Route::get('/other-calculators/edit/{any}',[OtherCalculatorsController::class,'edit'])->name('other_calculators_admin.edit');
        Route::post('/other-calculators/update/{any}',[OtherCalculatorsController::class,'update'])->name('other_calculators_admin.update');

        Route::get('/other-calculators-cat',[OtherCalculatorsController::class,'other_admin_list'])->name('other_calculators_cat_admin');
        Route::get('/other-calculators-cat/add',[OtherCalculatorsController::class,'other_admin_add'])->name('other_calculators_cat_admin.add');
        Route::post('/other-calculators-cat/insert',[OtherCalculatorsController::class,'other_admin_insert'])->name('other_calculators_cat_admin.insert');
        Route::get('/other-calculators-cat/edit/{any}',[OtherCalculatorsController::class,'other_admin_edit'])->name('other_calculators_cat_admin.edit');
        Route::post('/other-calculators-cat/update/{any}',[OtherCalculatorsController::class,'other_admin_update'])->name('other_calculators_cat_admin.update');

        /********************CONTENT TYPES********************/
        Route::get('/content-types',[ContentTypeController::class,'index'])->name('content_types_admin');
        Route::get('/content-types/add',[ContentTypeController::class,'add'])->name('content_types_admin.add');
        Route::post('/content-types/insert',[ContentTypeController::class,'insert'])->name('content_types_admin.insert');
        Route::get('/content-types/edit/{any}',[ContentTypeController::class,'edit'])->name('content_types_admin.edit');
        Route::post('/content-types/update/{any}',[ContentTypeController::class,'update'])->name('content_types_admin.update');

        /********************POPUPS********************/
        Route::get('/popups',[AdminPopupController::class,'index'])->name('admin.popups.index');
        Route::get('/popups/create',[AdminPopupController::class,'create'])->name('admin.popups.create');
        Route::post('/popups',[AdminPopupController::class,'store'])->name('admin.popups.store');
        Route::get('/popups/{id}/edit', [AdminPopupController::class, 'edit'])->name('admin.popups.edit');
        Route::put('/popups/{id}', [AdminPopupController::class, 'update'])->name('admin.popups.update');
        Route::delete('/popups/{id}/delete', [AdminPopupController::class, 'destroy'])->name('admin.popups.destroy');

        // Plan Masters Routes
        Route::prefix('plans')->name('admin.plans.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PlanController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\PlanController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\PlanController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\PlanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\PlanController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\PlanController::class, 'destroy'])->name('destroy');
            Route::post('/toggle-status', [\App\Http\Controllers\Admin\PlanController::class, 'toggleStatus'])->name('toggle_status');
            Route::post('/toggle-development', [\App\Http\Controllers\Admin\PlanController::class, 'toggleDevelopment'])->name('toggle_development');
        });

        Route::prefix('plan-variants')->name('admin.plan_variants.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PlanVariantController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\PlanVariantController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\PlanVariantController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\PlanVariantController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\PlanVariantController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\PlanVariantController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('push-notifications')->name('admin.push_notifications.')->group(function () {
            Route::get('/', [PushNotificationController::class, 'index'])->name('index');
            Route::get('/create', [PushNotificationController::class, 'create'])->name('create');
            Route::post('/', [PushNotificationController::class, 'store'])->name('store');
            Route::get('/{id}', [PushNotificationController::class, 'show'])->name('show');
            Route::delete('/{id}', [PushNotificationController::class, 'destroy'])->name('destroy');
        });

        /********************APP USAGE ANALYTICS********************/
        Route::get('/app-usage', [AppUsageController::class, 'index'])->name('app_usage_admin');
        Route::get('/app-usage/chart-data', [AppUsageController::class, 'chartData'])->name('app_usage_admin.chart_data');
        Route::get('/app-usage/datatable', [AppUsageController::class, 'datatableData'])->name('app_usage_admin.datatable');
        Route::get('/app-usage/export', [AppUsageController::class, 'exportCsv'])->name('app_usage_admin.export');

        /********************MEDICLAIM CALCULATOR CONFIGURATION********************/
        Route::prefix('mediclaim-calculator')->name('admin.mediclaim_calculator.')->group(function () {
            Route::prefix('categories')->name('categories.')->group(function () {
                Route::get('/', [MediclaimCalculatorCategoryController::class, 'index'])->name('index');
                Route::get('/datatable', [MediclaimCalculatorCategoryController::class, 'datatableData'])->name('datatable');
                Route::get('/create', [MediclaimCalculatorCategoryController::class, 'create'])->name('create');
                Route::post('/', [MediclaimCalculatorCategoryController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [MediclaimCalculatorCategoryController::class, 'edit'])->name('edit');
                Route::put('/{id}', [MediclaimCalculatorCategoryController::class, 'update'])->name('update');
                Route::delete('/{id}', [MediclaimCalculatorCategoryController::class, 'destroy'])->name('destroy');
                Route::post('/toggle-status', [MediclaimCalculatorCategoryController::class, 'toggleStatus'])->name('toggle_status');
                Route::post('/reorder', [MediclaimCalculatorCategoryController::class, 'reorder'])->name('reorder');
            });

            Route::prefix('products')->name('products.')->group(function () {
                Route::get('/', [MediclaimCalculatorProductController::class, 'index'])->name('index');
                Route::get('/datatable', [MediclaimCalculatorProductController::class, 'datatableData'])->name('datatable');
                Route::get('/create', [MediclaimCalculatorProductController::class, 'create'])->name('create');
                Route::post('/', [MediclaimCalculatorProductController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [MediclaimCalculatorProductController::class, 'edit'])->name('edit');
                Route::put('/{id}', [MediclaimCalculatorProductController::class, 'update'])->name('update');
                Route::delete('/{id}', [MediclaimCalculatorProductController::class, 'destroy'])->name('destroy');
                Route::post('/toggle-status', [MediclaimCalculatorProductController::class, 'toggleStatus'])->name('toggle_status');
                Route::post('/toggle-upcoming', [MediclaimCalculatorProductController::class, 'toggleUpcoming'])->name('toggle_upcoming');
                Route::post('/reorder', [MediclaimCalculatorProductController::class, 'reorder'])->name('reorder');
            });
        });

        /********************CALCULATOR SETTINGS********************/
        Route::prefix('calculator-settings')->name('admin.calculator_settings.')->group(function () {
            Route::get('/', [CalculatorSettingController::class, 'index'])->name('index');
            Route::put('/', [CalculatorSettingController::class, 'update'])->name('update');
        });

    });
});
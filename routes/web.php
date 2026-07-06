<?php
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\MetaController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\AddingCompany;
use App\Http\Controllers\Lead;

/*
|--------------------------------------------------------------------------
| GET Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'login'])->name('login');
Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::middleware('checkUserLogin')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | GET Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/google/month', [HomeController::class, 'googlePerMonth'])->name('googlePerMonth');
    Route::get('/google/day', [HomeController::class, 'googlePerDay'])->name('googlePerDay');
    Route::get('/meta/month', [HomeController::class, 'metaPerMonth'])->name('metaPerMonth');
    Route::get('/meta/day', [HomeController::class, 'metaPerDay'])->name('metaPerDay');
    Route::get('/logout', [HomeController::class, 'logOut'])->name('logOut');
    /*
    |--------------------------------------------------------------------------
    | POST Routes
    |--------------------------------------------------------------------------
    */
    Route::post('/create/google/month', [HomeController::class, 'createGooglePerMonth'])->name('createGooglePerMonth');
    Route::post('/get/google/month', [HomeController::class, 'getGooglePerMonth'])->name('getGooglePerMonth');

    Route::post('/create/google/day', [HomeController::class, 'createGooglePerDay'])->name('createGooglePerDay');
    Route::post('/get/google/day', [HomeController::class, 'getGooglePerDay'])->name('getGooglePerDay');

    Route::post('/create/meta/month', [HomeController::class, 'createMetaPerMonth'])->name('createMetaPerMonth');
    Route::post('/get/meta/month', [HomeController::class, 'getMetaPerMonth'])->name('getMetaPerMonth');

    Route::post('/create/meta/day', [HomeController::class, 'createMetaPerDay'])->name('createMetaPerDay');
    Route::post('/get/meta/day', [HomeController::class, 'getMetaPerDay'])->name('getMetaPerDay');

    Route::post('/del/googlepermonth', [HomeController::class, 'delGooglePerMonth'])->name('delGooglePerMonth');
    Route::post('/edit/googlepermonth', [HomeController::class, 'editGooglePerMonth'])->name('editGooglePerMonth');
    Route::post('/update/googlepermonth', [HomeController::class, 'updateGooglePerMonth'])->name('updateGooglePerMonth');

    Route::post('/del/googleperday', [HomeController::class, 'delGooglePerDay'])->name('delGooglePerDay');
    Route::post('/edit/googleperday', [HomeController::class, 'editGooglePerDay'])->name('editGooglePerDay');
    Route::post('/update/googleperday', [HomeController::class, 'updateGooglePerDay'])->name('updateGooglePerDay');

    Route::post('/del/metapermonth', [HomeController::class, 'delMetaPerMonth'])->name('delMetaPerMonth');
    Route::post('/edit/metapermonth', [HomeController::class, 'editMetaPerMonth'])->name('editMetaPerMonth');
    Route::post('/update/metapermonth', [HomeController::class, 'updateMetaPerMonth'])->name('updateMetaPerMonth');

    Route::post('/del/metaperday', [HomeController::class, 'delMetaPerDay'])->name('delMetaPerDay');
    Route::post('/edit/metaperday', [HomeController::class, 'editMetaPerDay'])->name('editMetaPerDay');
    Route::post('/update/metaperday', [HomeController::class, 'updateMetaPerDay'])->name('updateMetaPerDay');

    Route::post('/get/gpd', [HomeController::class, 'getGPD'])->name('getGPD');
    Route::post('/get/mpd', [HomeController::class, 'getMPD'])->name('getMPD');
    /*
    |--------------------------------------------------------------------------
    | GOOGLE PER MONTH SERVICE
    |--------------------------------------------------------------------------
    */
    Route::post('/categories/gpm', [HomeController::class, 'categoriesGPM'])->name('categories-gpm');
    Route::post('/categories/gpm/get', [HomeController::class, 'categoriesGPMGet'])->name('categoriesGPMGet');
    /*
    |--------------------------------------------------------------------------
    | META PER MONTH SERVICE
    |--------------------------------------------------------------------------
    */
    Route::post('/categories/mpm', [HomeController::class, 'categoriesMPM'])->name('categories-mpm');
    Route::post('/categories/mpm/get', [HomeController::class, 'categoriesMPMGet'])->name('categoriesMPMGet');
    Route::post('/get/date/gpm', [HomeController::class, 'dateCategoriesGPM'])->name('dateCategoriesGPM');
    Route::post('/get/date/mpm', [HomeController::class, 'dateCategoriesMPM'])->name('dateCategoriesMPM');
    /*
    |--------------------------------------------------------------------------
    | USER PERMISSION SERVICE
    |--------------------------------------------------------------------------
    */
    Route::get('/user/permission/view', [HomeController::class, 'userPermissionView'])->name('userPermission');
    Route::get('/get/all/user', [HomeController::class, 'getAllUser'])->name('userListTable');
    Route::get('/user/update/permission', [HomeController::class, 'UserPermissionUpdate'])->name('UserPermissionUpdate');
    Route::get('/user/edit', [HomeController::class, 'EditingUser'])->name('EditingUser');
    Route::get('/user/update/info', [HomeController::class, 'UpdateUserForm'])->name('UpdateUserForm');
    Route::get('/user/del/info', [HomeController::class, 'DeleteUserForm'])->name('DeleteUserForm');
    /*
    |--------------------------------------------------------------------------
    | GOOGLE ANALYTICS SERVICE
    |--------------------------------------------------------------------------
    */
    Route::get('/analytics/google/month', [AnalyticsController::class, 'GoogleMonth'])->name('GoogleMonth');
    Route::get('/analytics/google/month/cate', [AnalyticsController::class, 'GoogleYearCategories'])->name('GoogleYearCategories');
    /*
    |--------------------------------------------------------------------------
    | GET COMPANY NAME
    |--------------------------------------------------------------------------
    */
    Route::get('/cat/company', [AnalyticsController::class, 'CategoriesCompany'])->name('CategoriesCompany');
    /*
    |--------------------------------------------------------------------------
    | META ANALYTICS SERVICE
    |--------------------------------------------------------------------------
    */
    Route::get('/analytics/meta/chart/filter', [MetaController::class, 'filteringForChart'])->name('filteringForChart');
    Route::get('/analytics/meta/list/filter', [MetaController::class, 'filteringForList'])->name('filteringForList');
    Route::get('/analytics/meta/year/categorization', [MetaController::class, 'YearCategorizationAccordingMetaPerMonth'])->name('YearCategorizationAccordingMetaPerMonth');
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PROCESS SERVICE
    |--------------------------------------------------------------------------
    */
    Route::get('/analytics/dashboard/google', [dashboardController::class, 'dashboard']);
    Route::get('/analytics/dashboard/meta', [dashboardController::class, 'Meta']);
    Route::get('/dashboard/store/google', [dashboardController::class, 'DashboardGoogleStore']);
    Route::get('/dashboard/list/google', [dashboardController::class, 'DashboardGoogleList']);
    /*
    |--------------------------------------------------------------------------
    | ADDING COMPANY PROCESS
    |--------------------------------------------------------------------------
    */
    Route::get('/company/view', [AddingCompany::class, 'view'])->name('CompanyViwe');
    Route::get('/company/create', [AddingCompany::class, 'CreateCompany'])->name('CreateCompay');
    Route::get('/company/get', [AddingCompany::class, 'getCompany'])->name('getCompay');
    /*
    |--------------------------------------------------------------------------
    | CREATE META PROCESS
    |--------------------------------------------------------------------------
    */
    Route::get('/meta/create', [MetaController::class, 'metaCreate'])->name('metaCreate');
    /*
    |--------------------------------------------------------------------------
    | Lead Modules
    |--------------------------------------------------------------------------
    */
    Route::get('/lead/view/country',[Lead::class, 'LeadView'])->name('LeadCountry');
    Route::get('/lead/view/language',[Lead::class, 'LeadLanguage'])->name('LeadLanguage');
    Route::get('/lead/view/mobile',[Lead::class, 'LeadMobile'])->name('LeadMobile');
    Route::get('/lead/view/leadsource',[Lead::class, 'LeadSource'])->name('LeadSource');
    Route::get('/lead/view/interest',[Lead::class, 'LeadInterest'])->name('LeadInterest');
    Route::get('/lead/view/programmaticeventtriggers',[Lead::class, 'ProgrammaticEventTriggers'])->name('ProgrammaticEventTriggers');
});
// storing data
Route::post('/create/user', [HomeController::class, 'creatingUser'])->name('createUser');
Route::post('/user/login', [HomeController::class, 'userLogin'])->name('userLogin');

Route::get('/store/company/db', function () {
    return redirect()->route('login');
    dd('progress stopped');
    $data = [
        'Ceyhun Aydoğan', 'Dentfix', 'Serhan Derin', 'İlker Yazıcı', 'Gökhan Mersinlioğlu',
        'Ali Ofluoğlu', 'Mehmet Akif', 'Zeliha Gül', 'Serkan Aygın'
    ];
    foreach ($data as $item) {
        \App\Models\CompanyModel::create([
            'company' => $item,
        ]);
    }
});

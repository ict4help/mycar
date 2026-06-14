<?php

use App\Http\Controllers\InstallationsController;
use App\Http\Controllers\HomesController;
use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\CarGaragesController;
use App\Http\Controllers\CarServicesController;
use App\Http\Controllers\CarServiceTypesController;
use App\Http\Controllers\CarExpensesController;
use App\Http\Controllers\CarExpenseTypesController;
use App\Http\Controllers\CarShopsController;
use App\Http\Controllers\CarLocationsController;
use App\Http\Controllers\CarCurrencyTypesController;
use App\Http\Controllers\CarOdometerTypesController;
use App\Http\Controllers\CarFuelTypesController;
use App\Http\Controllers\CarFuelUnitsController;
use App\Http\Controllers\TypesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\FilesController;
use App\Http\Controllers\EmailLogsController;
use App\Http\Controllers\CronJobsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/registration-message', function () {
    return view('registration-message');
});

Route::get('/home', [HomesController::class, 'index'])->name('home');
// Route::get('/', [App\Http\Controllers\HomesController::class, 'index'])->name('home');

Route::post('/language-switch', [LanguageController::class, 'languageSwitch'])->name('language.switch');
Route::get('/getLogo/{file}', 'App\Http\Controllers\FilesController@getLogo')->name('getLogo');
Route::get('/getIcon/{file}', 'App\Http\Controllers\FilesController@getIcon')->name('getIcon');

Route::prefix('install')->group(function() {
    Route::get('/', [InstallationsController::class, 'welcome'])->name('install.welcome');
    Route::get('/step', [InstallationsController::class, 'step'])->name('install.step');
    Route::get('/step1', [InstallationsController::class, 'step1'])->name('install.step1');
    Route::post('/saveStep1', [InstallationsController::class, 'saveStep1'])->name('install.saveStep1');
    Route::get('/step2', [InstallationsController::class, 'step2'])->name('install.step2');
    Route::post('/runMigration', [InstallationsController::class, 'runMigration'])->name('install.runMigration');
    Route::get('/done', [InstallationsController::class, 'step3'])->name('install.step3');
});

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::middleware('auth')->group(function () {

    Route::get('/getCar/{any}', 'App\Http\Controllers\FilesController@getCar')->where('any', '.*')->name('getCar');
    // Here $any could be: folder1/file.jpg, folder1/folder2/file.png, justafile.jpeg
    
    Route::get('/description', function () { return view('description');});
    Route::get('/documentation', function () { return view('documentation');});
    
    //Route::post('/language-switch', [LanguageController::class, 'languageSwitch'])->name('language.switch');

    //Dashboard
    Route::resource('dashboard', 'App\Http\Controllers\DashboardsController');
    Route::get('/', [DashboardsController::class, 'index'])->name('dashboard');

    //User
    Route::resource('user', 'App\Http\Controllers\UsersController');
    Route::post('user_mass_destroy', [UsersController::class, 'massDestroy'])->name('user.mass_destroy');
    Route::get('user-modal/{id}', [UsersController::class, 'editModal'])->name('user.editModal');

    //User Profile
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::view('/profile/security', 'profile.security')->name('security');

    //Car Garage
    Route::resource('cargarage', 'App\Http\Controllers\CarGaragesController');
    Route::post('cargarage_mass_destroy', [CarGaragesController::class, 'massDestroy'])->name('cargarage.mass_destroy');
    Route::get('/cargarage/{id}/copy', [CarGaragesController::class, 'copyCar'])->name('cargarage.copy');
    Route::get('/cargarage/makedefault/{id}', [CarGaragesController::class, 'makeDefault'])->name('cargarage.makeDefault');
    Route::post('/cargarage/dragdefault/{carid}/{docid}', [CarGaragesController::class, 'dragDefault'])->name('cargarage.dragDefault');
    Route::post('newodometertype', [CarGaragesController::class, 'cargarageOdometerTypeStore'])->name('cargarageOdometerType.store');
    Route::post('newfueltype', [CarGaragesController::class, 'cargarageFuelType'])->name('cargarageFuelType.store');
    Route::post('newfuelunit', [CarGaragesController::class, 'cargarageFuelUnit'])->name('cargarageFuelUnit.store');
    Route::post('newcurrency', [CarGaragesController::class, 'cargarageCurrencyType'])->name('cargarageCurrencyType.store');
    Route::delete('/cardoc/{id}', [CarGaragesController::class, 'deleteCarDoc'])->name('carDoc.delete');
    Route::delete('/carpic/{id}', [CarGaragesController::class, 'deleteCarPic'])->name('carPic.delete');

    //Service
    Route::resource('carservice', 'App\Http\Controllers\CarServicesController');
    Route::post('carservice_mass_destroy', [CarServicesController::class, 'massDestroy'])->name('carservice.mass_destroy');

    //ServiceType
    Route::resource('carservicetype', 'App\Http\Controllers\CarServiceTypesController');
    Route::post('carservicetype_mass_destroy', [CarServiceTypesController::class, 'massDestroy'])->name('carservicetype.mass_destroy');

    //Expense
    Route::resource('carexpense', 'App\Http\Controllers\CarExpensesController');
    Route::post('carexpense_mass_destroy', [CarExpensesController::class, 'massDestroy'])->name('carexpense.mass_destroy');

    //ExpenseType
    Route::resource('carexpensetype', 'App\Http\Controllers\CarExpenseTypesController');
    Route::post('carexpensetype_mass_destroy', [CarExpenseTypesController::class, 'massDestroy'])->name('carexpensetype.mass_destroy');

    //Currency
    Route::resource('carcurrencytype', 'App\Http\Controllers\CarCurrencyTypesController');
    Route::post('carcurrencytype_mass_destroy', [CarCurrencyTypesController::class, 'massDestroy'])->name('carcurrencytype.mass_destroy');

    //Shop
    Route::resource('carshop', 'App\Http\Controllers\CarShopsController');
    Route::post('carshop_mass_destroy', [CarShopsController::class, 'massDestroy'])->name('carshop.mass_destroy');

    //Location
    Route::resource('carlocation', 'App\Http\Controllers\CarLocationsController');
    Route::post('carlocation_mass_destroy', [CarLocationsController::class, 'massDestroy'])->name('carlocation.mass_destroy');

    //OdometerType
    Route::resource('carodometertype', 'App\Http\Controllers\CarOdometerTypesController');
    Route::post('carodometertype_mass_destroy', [CarOdometerTypesController::class, 'massDestroy'])->name('carodometertype.mass_destroy');

    //FuelType
    Route::resource('carfueltype', 'App\Http\Controllers\CarFuelTypesController');
    Route::post('carfueltype_mass_destroy', [CarFuelTypesController::class, 'massDestroy'])->name('carfueltype.mass_destroy');

    //FuelUnit
    Route::resource('carfuelunit', 'App\Http\Controllers\CarFuelUnitsController');
    Route::post('carfuelunit_mass_destroy', [CarFuelUnitsController::class, 'massDestroy'])->name('carfuelunit.mass_destroy');

    //Type
    Route::resource('type', 'App\Http\Controllers\TypesController');
    Route::post('type_mass_destroy', [TypesController::class, 'massDestroy'])->name('type.mass_destroy');

    //Settings
    Route::resource('setting', 'App\Http\Controllers\SettingsController');
    Route::post('setting_mass_destroy', [SettingsController::class, 'massDestroy'])->name('setting.mass_destroy');
    Route::get('/license-check', [SettingsController::class, 'licenseCheck'])->name('license.check'); // For some reason license/check is not working
    Route::post('/update/import', [SettingsController::class, 'importUpdate'])->name('update.import');
    Route::get('/update/logs', [SettingsController::class, 'showUpdateLogs'])->name('update.logs');
    Route::post('/run-update-cleanup', [SettingsController::class, 'runCleanup'])->name('update.cleanup');
    Route::get('/update/download', [SettingsController::class, 'downloadZip'])->name('update.download');
    Route::post('/admin/maintenance-toggle', [App\Http\Controllers\SettingsController::class, 'toggleMaintenance'])->name('admin.maintenance.toggle');

    //Save or Get file
    Route::get('/uploadCar/{filename}', [FilesController::class, 'getCarImage'])->name('uploadCar.getCarImage');
    Route::get('/uploadDoc/{filename}', [FilesController::class, 'getCarDoc'])->name('uploadCar.getCarDoc');
    Route::get('/carImage/{file}', 'App\Http\Controllers\FilesController@getCarImage')->name('getCarImage');
    Route::get('/carDoc/{file}', 'App\Http\Controllers\FilesController@getCarDoc')->name('getCarDoc');
    //Route::get('/carDoc/{file}', 'App\Http\Controllers\CarGaragesController@getCarDoc')->name('getCarDoc');

    //Email Log
    Route::resource('emaillog', 'App\Http\Controllers\EmailLogsController');
    Route::get('emaillog_deleteall', [EmailLogsController::class, 'DeleteAll'])->name('emaillog.DeleteAll');

    //CronJob
    Route::resource('cronjob', CronJobsController::class);
    Route::post('cronjob_mass_destroy', [CronJobsController::class, 'massDestroy'])->name('cronjob.mass_destroy');

    // Con Jobs
    Route::get('cronjoball', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('run:cron-job-all');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('cronjoball');

    //Setting-Commands
    Route::get('updatecleanup', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('run:updatecleanup');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('updatecleanup');
    Route::get('artisancommands', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('run:artisancommands');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('artisancommands');
    Route::post('cacheclear', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('cache:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->name('cacheclear');
    Route::post('configclear', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('config:clear');
            Artisan::call('cache:forget available_locales');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('configclear');
    Route::post('viewclear', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('view:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('viewclear');
    Route::post('composer-dump-autoload', function () {
        if (Auth::user()->role == 'Admin') {
            // shell_exec('php artisan dump-autoload');
            shell_exec('composer dump-autoload');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('composer-dump-autoload');
    Route::post('routeclear', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('route:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('routeclear');
    Route::post('keygenerate', function () {
        if (Auth::user()->role == 'Admin') {
            Artisan::call('key:generate');
            Auth::guard('web')->logout();
            return redirect('/');
        }else{
            return redirect()->back()->with('error', __('general.This_Command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('keygenerate');

});

require __DIR__.'/auth.php';

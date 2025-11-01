<?php

use App\Models\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ComponentController;
use App\Http\Controllers\AircraftTypeController;
use App\Http\Controllers\AircraftRegistrationController;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function() {
    return view('login');
});

Route::get('/test', function() {
    return view('component.pdf');
});

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login_check', [UserController::class, 'loginCheck'])->name('login_check');

//Otp
Route::get('/otp', [OtpController::class, 'form'])->name('otp-input');
Route::post('/otp-send', [OtpController::class, 'sendOtp'])->name('otp-send');
Route::post('/otp-verify', [OtpController::class, 'verifyOtp'])->name('otp-verify');

Route::middleware(['auth'])->group(function () {
    // Web
    Route::get('/back', [WebController::class, 'back'])->name('back');
    Route::get('/trash', [WebController::class, 'trashList'])->name('trash');
    Route::get('/account', [WebController::class, 'account'])->name('account');
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
    Route::get('/component', [WebController::class, 'component'])->name('component');
    Route::get('/aircraft-type', [WebController::class, 'type'])->name('aircraft-type');
    Route::get('/aircraft-regis', [WebController::class, 'registration'])->name('aircraft-regis');

    // Log
    Route::get('/take', [LogController::class, 'take'])->name('take');
    Route::get('/lend', [LogController::class, 'lend'])->name('lend');
    Route::post('/store-take', [LogController::class, 'storeTake'])->name('store-take');
    Route::post('/store-lend', [LogController::class, 'storeLend'])->name('store-lend');

    //Componenet
    Route::get('/component/trash/{id}', [ComponentController::class, 'trash'])->name('component.trash');
    Route::get('/add-component', [ComponentController::class, 'addComponent'])->name('add-component');
    Route::get('/component.restore/{id}', [ComponentController::class, 'restore'])->name('component.restore');
    Route::post('/store-component', [ComponentController::class, 'storeComponent'])->name('store-component');
    Route::get('/component/{id}/detail', [WebController::class, 'detailComponent'])->name('detail-component');
    Route::get('/edit-component/{id}', [ComponentController::class, 'editComponent'])->name('edit-component');
    Route::put('/update-component/{id}', [ComponentController::class, 'updateComponent'])->name('update-component');
    Route::get('/delete-component/{id}', [ComponentController::class, 'deleteComponent'])->name('delete-component');
    Route::get('/status-component/{id}', [ComponentController::class, 'statusComponent'])->name('status-component');
    Route::get('/component/{id}/detail', [ComponentController::class, 'detailComponent'])->name('detail-component');

    //Component Report
    Route::get('/component/{id}/export-pdf', [ComponentController::class, 'exportPdf'])->name('export-pdf-component');
    Route::get('/component/report/{month}', [ComponentController::class, 'monthlyComponentReportPDF'])->name('component-report');
    Route::get('/component/report-excel/{month}', [ComponentController::class, 'exportExcelMonthly'])->name('component-report-excel');

    //User
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/register', [UserController::class, 'register'])->name('add-user');
    Route::post('/user/trash', [UserController::class, 'trash'])->name('user.trash');
    Route::get('/edit-user/{id}', [UserController::class, 'editUser'])->name('edit-user');
    Route::post('/user.restore', [UserController::class, 'restore'])->name('user.restore');
    Route::put('/update-user/{id}', [UserController::class, 'updateUser'])->name('update-user');
    Route::get('/delete-user/{id}', [UserController::class, 'deleteUser'])->name('delete-user');
    Route::post('/register-check', [UserController::class, 'registerCheck'])->name('store-user');
    Route::get('/forgot-password', [UserController::class, 'forgotPass'])->name('forgot-password');

    //Type
    Route::post('/type/trash', [AircraftTypeController::class, 'trash'])->name('type.trash');
    Route::post('/type-store', [AircraftTypeController::class, 'store'])->name('type-store');
    Route::get('/type-edit/{id}', [AircraftTypeController::class, 'edit'])->name('type-edit');
    Route::get('/type-create', [AircraftTypeController::class, 'create'])->name('type-create');
    Route::post('/type.restore', [AircraftTypeController::class, 'restore'])->name('type.restore');
    Route::put('/type-update/{id}', [AircraftTypeController::class, 'update'])->name('type-update');
    Route::get('/type-delete/{id}', [AircraftTypeController::class, 'delete'])->name('type-delete');

    //Registration
    Route::post('/regis-store', [AircraftRegistrationController::class, 'store'])->name('regis-store');
    Route::get('/regis-edit/{id}', [AircraftRegistrationController::class, 'edit'])->name('regis-edit');
    Route::get('/regis-create', [AircraftRegistrationController::class, 'create'])->name('regis-create');
    Route::put('/regis-update/{id}', [AircraftRegistrationController::class, 'update'])->name('regis-update');
    Route::get('/regis-delete/{id}', [AircraftRegistrationController::class, 'delete'])->name('regis-delete');
    Route::post('/registration/trash', [AircraftRegistrationController::class, 'trash'])->name('registration.trash');
    Route::post('/registration.restore', [AircraftRegistrationController::class, 'restore'])->name('registration.restore');

    //Component Out
    Route::get('/component-out', [ComponentOutController::class, 'index'])->name('component-out');
});

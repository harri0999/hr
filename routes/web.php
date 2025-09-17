<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\Admin\MasterBranchController;
use App\Http\Controllers\Admin\MasterDeptController;
use App\Http\Controllers\Admin\MasterEmployeeController;
use App\Http\Controllers\Admin\MstHolidayController;
use App\Http\Controllers\Admin\MstPeriodeController;
use App\Http\Controllers\Admin\TrLeaveController;
use App\Http\Controllers\Admin\TrLateEarlyController;
use App\Http\Controllers\Admin\ProcessController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('admin')->group(function() {
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])->name('admin.dashboard');
    Route::get('/admin/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/admin/profile/store', [AdminController::class, 'AdminProfileStore'])->name('admin.profile.store');
    Route::get('/admin/change/password', [AdminController::class, 'AdminChangePassword'])->name('admin.change.password');
    Route::post('/admin/password/update', [AdminController::class, 'AdminPasswordUpdate'])->name('admin.password.update');
});

Route::get('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login');
Route::post('/admin/login_submit', [AdminController::class, 'AdminLoginSubmit'])->name('admin.login_submit');
Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
    
// All Route For Branch
Route::middleware('branch')->group(function() {
    Route::get('/branch/dashboard', [BranchController::class, 'BranchDashboard'])->name('branch.dashboard');
    Route::get('/branch/profile', [BranchController::class, 'BranchProfile'])->name('branch.profile');
    Route::post('/branch/profile/store', [BranchController::class, 'BranchProfileStore'])->name('branch.profile.store');
    Route::get('/branch/change/password', [BranchController::class, 'BranchChangePassword'])->name('branch.change.password');
    Route::post('/branch/password/update', [BranchController::class, 'BranchPasswordUpdate'])->name('branch.password.update');
});

Route::get('/branch/login', [BranchController::class, 'BranchLogin'])->name('branch.login');
Route::get('/branch/register', [BranchController::class, 'BranchRegister'])->name('branch.register');
Route::post('/branch/register_submit',[BranchController::class, 'BranchRegisterSubmit'])->name('branch.register_submit');
Route::post('/branch/login_submit',[BranchController::class, 'BranchLoginSubmit'])->name('branch.login_submit');
Route::get('/branch/logout', [BranchController::class, 'BranchLogout'])->name('branch.logout');

// Master Branch
Route::middleware('admin')->group(function() {
    Route::controller(MasterBranchController::class)->group(function(){
        Route::get('/branch/view', 'MasterBranchView')->name('branch.view');
        Route::get('/branch/add', 'MasterBranchAdd')->name('branch.add');
        Route::post('/branch/store', 'MasterBranchStore')->name('branch.store');
        Route::get('/branch/edit/{id}', 'MasterBranchEdit')->name('branch.edit');
        Route::post('/branch/update', 'MasterBranchUpdate')->name('branch.update');
        Route::get('/branch/delete/{id}', 'MasterBranchDelete')->name('branch.delete');        
    });;

    Route::controller(MasterDeptController::class)->group(function(){
        Route::get('/dept/view', 'MasterDeptView')->name('dept.view');
        Route::get('/dept/add', 'MasterDeptAdd')->name('dept.add');
        Route::post('/dept/store', 'MasterDeptStore')->name('dept.store');
        Route::get('/dept/edit/{id}', 'MasterDeptEdit')->name('dept.edit');
        Route::post('/dept/update', 'MasterDeptUpdate')->name('dept.update');
        Route::get('/dept/delete/{id}', 'MasterDeptDelete')->name('dept.delete');        
    });;

    Route::controller(MasterEmployeeController::class)->group(function(){
        Route::get('/employee/view', 'MasterEmployeeView')->name('employee.view');
        Route::get('/employee/add', 'MasterEmployeeAdd')->name('employee.add');
        Route::post('/employee/store', 'MasterEmployeeStore')->name('employee.store');
        Route::get('/employee/edit/{id}', 'MasterEmployeeEdit')->name('employee.edit');
        Route::post('/employee/update', 'MasterEmployeeUpdate')->name('employee.update');
        Route::get('/employee/delete/{id}', 'MasterEmployeeDelete')->name('employee.delete');        
        Route::get('/changeStatus', 'changeStatus');        
    });;

    Route::controller(MstHolidayController::class)->group(function(){
        Route::get('/holiday/view', 'MasterHolidayView')->name('holiday.view');
        Route::get('/holiday/add', 'MasterHolidayAdd')->name('holiday.add');
        Route::post('/holiday/store', 'MasterHolidayStore')->name('holiday.store');
        Route::get('/holiday/edit/{id}', 'MasterHolidayEdit')->name('holiday.edit');
        Route::post('/holiday/update', 'MasterHolidayUpdate')->name('holiday.update');
        Route::get('/holiday/delete/{id}', 'MasterHolidayDelete')->name('holiday.delete');        
    });;

    Route::controller(MstPeriodeController::class)->group(function(){
        Route::get('/periode/view', 'MasterPeriodeView')->name('periode.view');
        Route::get('/periode/add', 'MasterPeriodeAdd')->name('periode.add');
        Route::post('/periode/store', 'MasterPeriodeStore')->name('periode.store');
        Route::get('/periode/edit/{id}', 'MasterPeriodeEdit')->name('periode.edit');
        Route::post('/periode/update', 'MasterPeriodeUpdate')->name('periode.update');
        Route::get('/periode/delete/{id}', 'MasterPeriodeDelete')->name('periode.delete');        
    });;

    Route::controller(TrLeaveController::class)->group(function(){
        Route::get('/trLeave/view', 'TrLeaveView')->name('trLeave.view');
        Route::get('/trLeave/add', 'TrLeaveAdd')->name('trLeave.add');
        Route::post('/trLeave/store', 'TrLeaveStore')->name('trLeave.store');
        Route::get('/trLeave/edit/{id}', 'TrLeaveEdit')->name('trLeave.edit');
        Route::post('/trLeave/update', 'TrLeaveUpdate')->name('trLeave.update');
        Route::get('/trLeave/delete/{id}', 'TrLeaveDelete')->name('trLeave.delete');        
    });;

    Route::controller(TrLateEarlyController::class)->group(function(){
        Route::get('/trLateEarly/view', 'TrLateEarlyView')->name('trLateEarly.view');
        Route::get('/trLateEarly/add', 'TrLateEarlyAdd')->name('trLateEarly.add');
        Route::post('/trLateEarly/store', 'TrLateEarlyStore')->name('trLateEarly.store');
        Route::get('/trLateEarly/edit/{id}', 'TrLateEarlyEdit')->name('trLateEarly.edit');
        Route::post('/trLateEarly/update', 'TrLateEarlyUpdate')->name('trLateEarly.update');
        Route::get('/trLateEarly/delete/{id}', 'TrLateEarlyDelete')->name('trLateEarly.delete');        
    });;

    Route::controller(ProcessController::class)->group(function(){
        Route::get('/process/att', 'ProcessAtt')->name('process.att');
        Route::post('/process/store', 'ProcessStore')->name('process.store');
    });;

    Route::controller(ReportController::class)->group(function(){
        Route::get('/report/attByEmployee', 'attByEmployee')->name('rpt.attByEmpl');
        Route::post('/report/reportPdf', 'reportPdf')->name('rpt.reportPdf');
    });;

    
});



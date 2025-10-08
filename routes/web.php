<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeDataController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\PayrollDataController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterationController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
//** To show registration form**//
Route::get('/register', function () { return view('./auth/register'); });

//** To push new user data to the user database during registration**//
Route::post('/register', [RegisterationController::class, 'register'])->name('register');

//* To show login form*//
Route::get('/login', function () { return view('./auth/login'); });
Route::post('/login', [LoginController::class, 'store'])->name('login');


//* To login to the dashboard*//
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/employees', [EmployeeDataController::class, 'index'])->name('employee.index');
});

// Redirect to Employee Page
Route::get('/employeedata', [EmployeeDataController::class, 'index'])->name('employee-index');
Route::get('/employeeForm', [EmployeeDataController::class, 'create'])->name('employee-create');
Route::post('/employeedata', [EmployeeDataController::class, 'store'])->name('employeedata-store');

Route::get('/employeeForm/{id}/edit', [EmployeeDataController::class, 'edit'])->name('employee-edit');
Route::put('/employeedata/{id}', [EmployeeDataController::class, 'update'])->name('employeedata-update');

Route::delete('/employee/{id}', [EmployeeDataController::class, 'destroy'])->name('employee-destroy');

Route::post('/employees', [EmployeeDataController::class, 'store'])->name('employeedata-store');

// Route untuk logout
Route::any('/logout.do', [LogoutController::class, 'logout'])->name('logout');

// Route untuk menampilkan daftar payroll
// Route::get('/payrolls/payrolldata', [PayrollDataController::class, 'index'])->name('payrolldata.index');
Route::get('/payrolldata', [PayrollDataController::class, 'index'])->name('payrolldata.index');

// Route untuk menyimpan data payroll baru
Route::post('/payrolldata', [PayrollDataController::class, 'store'])->name('payrolldata.store');

Route::get('/payrolldata/{month}/{year}', [PayrollDataController::class, 'show'])->name('payrolldata.show');
Route::delete('/payrolldata/{id}', [PayrollDataController::class, 'destroy'])->name('payrolldata.destroy');

// Route::get('/slipgaji/{id}', [PayrollDataController::class, 'showSlip'])->name('slipgaji-showSlip');
Route::get('/payrolls/slipgaji/{id}/download', [PayrollDataController::class, 'downloadSlip'])->name('slipgaji-downloadSlip');
Route::get('/slipgaji-downloadSlip/{id}', [PayrollDataController::class, 'downloadPDF'])->name('slipgaji-downloadSlip');
Route::get('payrolldata/slipgaji/{id}/download', [PayrollDataController::class, 'downloadSlipGaji'])->name('slipgaji-downloadSlip');

Route::get('payrolls/slip/{id}', [PayrollDataController::class, 'slipgajiShowSlip'])->name('slipgaji.show');
Route::get('payrolls/slip/download/{id}', [PayrollDataController::class, 'slipgajiDownloadSlip'])->name('slipgaji.download');

Route::get('/payrolls/{year}/{month}/details', [PayrollDataController::class, 'showMonthlyDetail'])->name('payrolls.showMonthlyDetail');
Route::get('/payrolls/slipgaji/{id}', [PayrollDataController::class, 'slipgajiShowSlip'])->name('slipgaji-showSlip');
Route::get('/payrolls/slipgaji/download/{id}', [PayrollDataController::class, 'slipgajiDownloadSlip'])->name('slipgaji-downloadSlip');



Route::middleware('auth')->group(function () {
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['web'])->group(function () {
    Route::get('/overtime', [OvertimeController::class, 'index'])->name('overtime.index');
    Route::get('/overtime/create', [OvertimeController::class, 'create'])->name('overtime.create');
    Route::post('/overtime', [OvertimeController::class, 'store'])->name('overtime.store');
    Route::get('/overtime/edit/{id}', [OvertimeController::class, 'edit'])->name('overtime.edit');
    Route::put('/overtime/update/{id}', [OvertimeController::class, 'update'])->name('overtime.update');
    Route::delete('/overtime/{id}', [OvertimeController::class, 'destroy'])->name('overtime.destroy');;
});

Route::resource('absences', AbsenceController::class);
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReferralDetailsController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use App\Models\ReferralDetails;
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


Route::middleware(['role:admin'])->group(function () {
    Route::prefix('profile')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admins')->name('admins.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/', [AdminController::class, 'store'])->name('store');
        Route::patch('/{admin}', [AdminController::class, 'update'])->name('update');
        Route::delete('/{admin}', [AdminController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::patch('/{admin}', [AdminController::class, 'update'])->name('update');
        Route::delete('/{admin}', [AdminController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('referrals')->name('referrals.')->group(function () {
        Route::get('/', [ReferralDetailsController::class, 'index'])->name('index');
        Route::patch('/{referral}', [ReferralDetailsController::class, 'update'])->name('update');
    });

    Route::prefix('approvals')->name('approvals.')->group(function () {
        Route::get('/', [ApprovalController::class, 'index'])->name('index');
        Route::patch('/{approval}', [ApprovalController::class, 'update'])->name('update');
    });

    Route::prefix('schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/', [ScheduleController::class, 'store'])->name('store');
        Route::get('/{schedule}', [ScheduleController::class, 'show'])->name('show');
        Route::patch('/{schedule}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/{schedule}', [ScheduleController::class, 'destroy'])->name('destroy');
        Route::post('/open/{schedule}', [ScheduleController::class, 'open'])->name('open');
        Route::patch('/close/{schedule}', [ScheduleController::class, 'close'])->name('close');
        Route::patch('/updateStudent/{schedule}', [ScheduleController::class, 'updateStudent'])->name('updateStudent');
    });
});

Route::middleware(['role:student'])->group(function () {
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::post('/upload-payment', [StudentController::class, 'uploadPayment'])->name('uploadPayment');
        Route::post('/edit-payment', [StudentController::class, 'editPayment'])->name('editPayment');
    });

    Route::prefix('schedulesStudent')->name('schedulesStudent.')->group(function () {
        Route::get('/', [ScheduleController::class, 'indexStudent'])->name('index');
        Route::post('/', [ScheduleController::class, 'scheduleCode'])->name('scheduleCode');
        Route::get('/{schedule}', [ScheduleController::class, 'showStudent'])->name('show');
        Route::post('/attendances', [ScheduleController::class, 'attendanceStore'])->name('attendanceStore');
    });
});

require __DIR__.'/auth.php';

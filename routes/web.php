<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'show'])->name('invitation.show');
Route::post('/xac-nhan', [InvitationController::class, 'rsvp'])->middleware('throttle:10,1')->name('invitation.rsvp');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dang-nhap', [AdminAuthController::class, 'show'])->name('login');
    Route::post('/dang-nhap', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::post('/dang-xuat', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/phan-hoi.csv', [AdminController::class, 'export'])->name('export');
        Route::get('/thiep', [AdminController::class, 'editSettings'])->name('settings');
        Route::put('/thiep', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/khach-moi', [AdminController::class, 'storeInvitee'])->name('invitees.store');
        Route::get('/lich-trinh', [AdminController::class, 'schedules'])->name('schedules');
        Route::post('/lich-trinh', [AdminController::class, 'storeSchedule'])->name('schedules.store');
        Route::get('/lich-trinh/{schedule}/sua', [AdminController::class, 'editSchedule'])->name('schedules.edit');
        Route::put('/lich-trinh/{schedule}', [AdminController::class, 'updateSchedule'])->name('schedules.update');
        Route::delete('/lich-trinh/{schedule}', [AdminController::class, 'deleteSchedule'])->name('schedules.delete');
        Route::get('/hinh-anh', [AdminController::class, 'photos'])->name('photos');
        Route::post('/hinh-anh', [AdminController::class, 'storePhoto'])->name('photos.store');
        Route::put('/hinh-anh/{photo}', [AdminController::class, 'updatePhoto'])->name('photos.update');
        Route::delete('/hinh-anh/{photo}', [AdminController::class, 'deletePhoto'])->name('photos.delete');
        Route::delete('/phan-hoi/{rsvp}', [AdminController::class, 'deleteRsvp'])->name('rsvps.delete');
    });
});

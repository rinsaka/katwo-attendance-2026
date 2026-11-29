<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlaceController;
use App\Http\Controllers\Admin\TimeController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\MailinfoController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\AnnouncementCategoryController;
use App\Http\Controllers\Admin\AnnouncementController;

// // Admin 認証不要
// Route::group(['prefix' => 'admin'], function() {
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
// });


// Admin ログイン画面
Route::get('/admin/login', [LoginController::class, 'create'])->name('admin.login');
// Admin ログイン
Route::post('/admin/login', [LoginController::class, 'store'])->name('admin.login.store');
// Admin ログアウト
Route::post('/admin/logout', [LoginController::class, 'destroy'])
                ->name('admin.logout');

// Admin ログイン後のみアクセス可
Route::middleware('auth:admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/activity/create', [DashboardController::class, 'create'])->name('admin.act_create');
    Route::get('/activity/{aid}', [DashboardController::class, 'edit'])->name('admin.act_edit');
    Route::patch('/activity', [DashboardController::class, 'update'])->name('admin_act_update');
    Route::post('/activity', [DashboardController::class, 'store'])->name('admin.act_store');
    Route::delete('/activity/{id}', [DashboardController::class, 'destory'])->name('admin.act_destory');

    Route::get('/place', [PlaceController::class, 'index'])->name('admin.place');
    Route::get('/place/create', [PlaceController::class, 'create'])->name('admin.place_create');
    Route::get('/place/{pid}', [PlaceController::class, 'edit'])->name('admin.place_edit');
    Route::delete('/place/{pid}', [PlaceController::class, 'destroy'])->name('admin.place_destroy');
    Route::get('/place/{pid}/delete', [PlaceController::class, 'delete'])->name('admin.place_delete');
    Route::patch('/place', [PlaceController::class, 'update'])->name('admin.place_update');
    Route::post('/place', [PlaceController::class, 'store'])->name('admin.place_store');


    Route::get('/time', [TimeController::class, 'index'])->name('admin.time');
    Route::get('/time/create', [TimeController::class, 'create'])->name('admin.time_create');
    Route::get('/time/{tid}', [TimeController::class, 'edit'])->name('admin.time_edit');
    Route::get('/time/{tid}/delete', [TimeController::class, 'delete'])->name('admin.time_delete');
    Route::patch('/time', [TimeController::class, 'update'])->name('admin.time_update');
    Route::post('/time', [TimeController::class, 'store'])->name('admin.time_store');
    Route::delete('/time/{pid}', [TimeController::class, 'destroy'])->name('admin.time_destroy');


    Route::get('/password', [PasswordController::class, 'passwd'])->name('admin.passwd');
    Route::patch('/password', [PasswordController::class, 'passwd_update'])->name('admin.passwd_update');

    Route::get('/userpassword', [PasswordController::class, 'userpasswd'])->name('admin.userpasswd');
    Route::patch('/userpassword', [PasswordController::class, 'userpasswd_update'])->name('admin.userpasswd_update');


    // Route::get('mailinfo', 'Admin\MailinfosController@edit')->name('admin.edit_mailinfo');
    // Route::post('mailinfo', 'Admin\MailinfosController@update')->name('admin.update_mailinfo');

    Route::get('/mailinfo', [MailinfoController::class, 'edit'])->name('admin.mailinfo_edit');
    Route::patch('/mailinfo', [MailinfoController::class, 'update'])->name('admin.update_mailinfo');

    Route::get('/announcement_category', [AnnouncementCategoryController::class, 'index'])->name('admin.announcementcategory');

    Route::get('/announcement', [AnnouncementController::class, 'index'])->name('admin.announcement');
    Route::get('/announcement/create', [AnnouncementController::class, 'create'])->name('admin.announcement_create');
    Route::get('/announcement/{an_id}/edit', [AnnouncementController::class, 'edit'])->name('admin.announcement_edit');
    Route::post('/announcement', [AnnouncementController::class, 'store'])->name('admin.announcement_store');
    Route::patch('/announcement', [AnnouncementController::class, 'update'])->name('admin.announcement_update');
    Route::post('/announcement/confirm_delete', [AnnouncementController::class, 'confirm_delete'])->name('admin.confirm_announcement_delete');
    Route::delete('/announcement', [AnnouncementController::class, 'destroy'])->name('admin.announcement_destroy');

});

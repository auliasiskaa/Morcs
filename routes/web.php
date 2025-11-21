<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\dashboardadminController;
use App\Http\Controllers\profileadminController;
use App\Http\Controllers\kegiatanController;
use App\Http\Controllers\masalahController;
use App\Http\Controllers\profileController;
use App\Http\Controllers\projekController;
use App\Http\Controllers\projekadminController;
use App\Http\Controllers\tambahmasalahController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\registerController;
use App\Http\Controllers\editController;
use App\Http\Controllers\datakeluhanController;
use App\Http\Controllers\dataclientController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageUploadController;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatAdminController;

Route::middleware('auth')->group(function () {
    Route::get('/chat/{userId?}', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/fetch/{userId}', [ChatController::class, 'fetch'])->name('chat.fetch');
});

Route::middleware('auth')->group(function () {
    Route::get('/chatadmin/{userId?}', [ChatAdminController::class, 'index'])->name('chatadmin.index');
    Route::post('/chatadmin/send', [ChatAdminController::class, 'send'])->name('chatadmin.send');
    Route::get('/chatadmin/fetch/{userId}', [ChatAdminController::class, 'fetch'])->name('chatadmin.fetch');
});

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login']);
Route::get('/register', [registerController::class, 'index'])->name('register');
Route::post('/regist', [registerController::class, 'store'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboardadmin', [dashboardadminController::class, 'index'])->name('dashboardadmin.dashboardadmin');

    // Data Client
    Route::get('/dataclient', [dataclientController::class, 'index'])->name('dataclient.index');
    Route::get('/dataclient/{id}/edit', [dataclientController::class, 'edit'])->name('dataclient.edit');
    Route::put('/dataclient/{id}', [dataclientController::class, 'update'])->name('dataclient.update');
    Route::delete('/dataclient/{id}', [dataclientController::class, 'destroy'])->name('dataclient.destroy');
    Route::get('/dataclient/create', [dataclientController::class, 'create'])->name('dataclient.create');
    Route::post('/dataclient', [dataclientController::class, 'store'])->name('dataclient.store');

    // Profile Admin
    Route::get('/profileadmin', [profileadminController::class, 'index'])->name('profileadmin.index');
    Route::put('/profileadmin', [profileadminController::class, 'update'])->name('profileadmin.update');
    Route::post('/profileadmin/image', [profileadminController::class, 'updateImage'])->name('profileadmin.image.update');
    Route::delete('/profileadmin/image', [profileadminController::class, 'deleteImage'])->name('profileadmin.image.delete');
    Route::put('/profileadmin/password', [profileadminController::class, 'updatePassword'])->name('profileadmin.password.update');

    // Dashboard User
    Route::get('/dashboard', [dashboardController::class, 'index'])
    ->name('dashboard.dashboard')
    ->middleware('auth'); // supaya hanya user login yang bisa akses


    // Profile User Routes
    Route::get('/profile', [profileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [profileController::class, 'update'])->name('profile.update');
    Route::post('/profile/image', [profileController::class, 'updateImage'])->name('profile.image.update');
    Route::delete('/profile/image', [profileController::class, 'deleteImage'])->name('profile.image.delete');
    Route::put('/profile/password', [profileController::class, 'updatePassword'])->name('profile.password.update');

    // Route untuk notifikasi
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
    ->name('notifications.markAllAsRead');
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.markAsRead');
    

    // Routes lainnya
    Route::get('/kegiatan', [kegiatanController::class, 'index']);
    Route::get('/masalah', [masalahController::class, 'index']);
    Route::get('/datakeluhan', [datakeluhanController::class, 'index']);
    Route::get('/edit', [editController::class, 'index']);
    Route::get('/projek', [projekController::class, 'index']);
    Route::get('/projekadmin', [projekadminController::class, 'index'])->name('projekadmin.index');
    Route::get('/tambahkeluhan', [tambahmasalahController::class, 'index'])->name('tambahmasalah.index');
    Route::put('/masalah/{id}/status', [masalahController::class, 'updateStatus'])->name('masalah.update.status');
    // Tambahkan route ini di dalam middleware auth
    Route::put('/admin/masalah/{id}', [masalahController::class, 'updateAdmin'])->name('admin.masalah.update')->middleware('auth');
    Route::put('/masalah/{id}/user-status', [masalahController::class, 'updateUserStatus'])->name('masalah.updateUserStatus');
});

// Routes lainnya tetap sama...
Route::post('/masalah/image/delete/{id}', [masalahController::class, 'deleteImage'])->name('masalah.image.delete');
Route::get('/masalah/{id}', [masalahController::class, 'show'])->name('masalah.show');
Route::get('/admin/masalah/{id}', [masalahController::class, 'showAdmin'])->name('admin.masalah.show')->middleware('auth');
Route::post('/upload-image', [masalahController::class, 'uploadImage'])->name('image.upload');
Route::post('/upload-image', [ImageUploadController::class, 'upload'])->name('image.upload');
Route::get('/masalah', [masalahController::class, 'index'])->name('masalah.index');
Route::post('/tambahkeluhan', [tambahmasalahController::class, 'store'])->name('tambahmasalah.store');
Route::delete('/masalah/{id}', [masalahController::class, 'destroy'])->name('masalah.destroy');
Route::resource('masalah', masalahController::class);
Route::get('/tambahmasalah/{id}/edit', [masalahController::class, 'edit'])->name('tambahmasalah.edit');
Route::put('/tambahmasalah/{id}', [masalahController::class, 'update'])->name('tambahmasalah.update');

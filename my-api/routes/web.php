<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/stats', [AdminController::class, 'getGlobalStats'])->name('admin.stats');
    Route::get('/users', [AdminController::class, 'usersView'])->name('admin.users');
    Route::get('/logs', [AdminController::class, 'viewLogs'])->name('admin.logs');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/messages', [AdminController::class, 'messagesView'])->name('admin.messages');
    Route::post('/users/{id}/make-pro', [AdminController::class, 'makePro'])->name('admin.makePro');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser');
    Route::get('/items', [AdminController::class, 'itemsView'])->name('admin.items');
    Route::get('/notifications', [AdminController::class, 'notificationsView'])->name('admin.notifications');
    Route::post('/notifications/send', [AdminController::class, 'sendNotification'])->name('admin.sendNotification');
});


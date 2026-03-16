<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\AdminController;
use Illuminate\Support\Facades\DB;


   Route::post("/register",[AuthController::class,"register"]);
   Route::post("/login", [AuthController::class, "login"]);
   Route::post("/logout", [AuthController::class, "logout"]);   
   Route::post("/forgot-password", [AuthController::class, "sendOtp"]);
   Route::post("/reset-password", [AuthController::class, "resetPasswordWithOtp"]);
   Route::post('/user/change-password', [AuthController::class, 'changePassword']);
   Route::post('/contact-us', [AuthController::class, 'contactUs']);
   Route::post('/notifications',[AdminController::class, 'getNotifications']);
    Route::post('/dashboard/stats', [ItemController::class, 'getDashboardStats']); 
    Route::post('/delete-account', [AuthController::class, 'deleteAccount']);
    Route::post('/delete-notifications', [AuthController::class, 'deleteNotifications']);
   


   Route::middleware('auth:sanctum')->post('/subscribe', function (Request $request) {
    $request->user()->update(['is_pro' => true]);
    return response()->json(['message' => 'Upgrade successful! You are now a Pro user.']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/items/fetch', [ItemController::class, 'index']);
    Route::post('/user/settings', [AuthController::class, 'getSettings']);
    Route::post('/items', [ItemController::class, 'store']); 
    Route::post('/items/expired', [ItemController::class, 'expiredItems']);  
    Route::post('/update-profile', [AuthController::class, 'updateProfile']);    
    
   
    Route::post('/items/show', [ItemController::class, 'show']);         
    Route::post('/items/update', [ItemController::class, 'update']);     
    Route::post('/items/delete', [ItemController::class, 'destroy']);    



    Route::prefix('admin')->group(function () {
        Route::get('/stats', [AdminController::class, 'getGlobalStats']);
        Route::get('/users', [AdminController::class, 'getAllUsers']);
        Route::get('/messages', [AdminController::class, 'getMessages']);
    });


});





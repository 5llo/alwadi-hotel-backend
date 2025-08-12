<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdvController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChargeOrderController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\MealReverseController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ResCafReservationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomReverseController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);



Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reverse-meal', [MealController::class, 'store']);
    Route::post('/reservation', [ReservationController::class, 'store']);
    Route::post('/charge-order', [ChargeOrderController::class, 'store']);
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::post('/reserve-room', [RoomReverseController::class, 'store']);
    Route::get('/my-room-reserves', [RoomReverseController::class, 'index']);
    Route::post('/reserve/confirm', [RoomReverseController::class, 'confirmReserve']);
    Route::get('/meal-reverses', [MealReverseController::class, 'index']);
    Route::post('/reservations/general', [ResCafReservationController::class, 'showByType']);

    Route::get('/user/home', [UserController::class, 'homeData']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/user/update-name', [UserController::class, 'updateName']);
    Route::post('/admin/delete-advertisement', [AdminController::class, 'deleteAdvertisement']);





















    //this for admin:

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::get('/admin/stats', [AdminController::class, 'getStats']); //tm
        Route::post('admin/rooms', [RoomController::class, 'store']);
        Route::get('/admin/rooms', [RoomController::class, 'indexforadmin']);
        Route::post('/ads', [AdvController::class, 'store']);//tm
        Route::get('/admin/users-orders', [AdminController::class, 'usersWithOrders']);
        Route::post('/admin/update-balance', [AdminController::class, 'updateBalance']);
        Route::post('/admin/users/delete', [AdminController::class, 'destroy']);
        Route::get('/admin/charge-orders', [AdminController::class, 'getchargeorder']);
        Route::post('/admin/charge-orders/update-status', [AdminController::class, 'updateStatus']);
        Route::post('/admin/show-reservation', [AdminController::class, 'showReservation']);
        Route::get('/admin/reverse-meals', [AdminController::class, 'reversemeal']);
        Route::post('/room/update', [RoomController::class, 'update']);
        Route::post('/room/delete', [RoomController::class, 'destroy']);
    });
});

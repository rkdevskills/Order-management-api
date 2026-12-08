<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Example of a route that requires the user to have the 'admin' role
    Route::get('/admin-only', function () {
        return response()->json(['message' => 'Welcome, admin!']);
    })->middleware('role:admin');

    // Example of a route that requires the user to have the 'staff' role
    Route::get('/staff-only', function () {
        return response()->json(['message' => 'Welcome, staff!']);
    })->middleware('role:staff');

    //both admin and staff can access this route
    Route::get('/admin-or-staff', function () {
        return response()->json(['message' => 'Welcome, admin or staff!']);
    })->middleware('role:admin,staff');


});

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('jwt.auth')->group(function () {
    Route::middleware('active')->group(function () {
            // Protected routes for authenticated users
            Route::get('/profile', function (Request $request) {
                return response()->json(['user' => $request->user()]);
            });

            Route::middleware('owner')->group(function () {
                Route::get('/owner/dashboard', function () {
                    return response()->json(['message' => 'Welcome to the owner dashboard']);
                });
            });
   

            // Admin-only routes
            Route::middleware('admin')->group(function () {
                Route::get('/admin/dashboard', function () {
                    return response()->json(['message' => 'Welcome to the admin dashboard']);
                });
            });
     });
});

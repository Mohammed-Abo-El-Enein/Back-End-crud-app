<?php

use App\Http\Controllers\ProductController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::get('/all/user', function () {
//     return User::all();
// });

use App\Http\Controllers\UserController;

// Route::get('/users', [UserController::class, 'index']);
// Route::get("/users/{id?}", [UserController::class, 'show']);

// Route::get('products/', [ProductController::class,'index']);
// Route::apiResource('user', UserController::class);
Route::apiResource('product', ProductController::class);

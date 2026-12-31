<?php

use App\Http\Controllers\AUTH\userAuthenticationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/register', [userAuthenticationController::class, 'Register']);
Route::post('/login', [userAuthenticationController::class, 'Login']);
Route::post('/forgetPassword', [userAuthenticationController::class, 'ForgetPassword']);
 Route::post('/resetPassword', [userAuthenticationController::class, 'ResetPassword']);
Route::middleware('auth:sanctum')->group(function () {
    // Route::get('/me', fn (Request $request) => new UserResource($request->user()));
    Route::post('/logout', [userAuthenticationController::class, 'Logout']);
   
});

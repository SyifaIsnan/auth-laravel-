<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    Route::prefix("auth")->group(function () {
        Route::post("register",[AuthController::class])->name("register");
        Route::post("login",[AuthController::class])->name("login");
        Route::post("logout", ['Auth:sanctum', AuthController::class])->name("logout");


    });
});

?>
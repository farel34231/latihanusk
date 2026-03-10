<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\Adminmidleware;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix("/auth")->group(function(){
    Route::post('/register', [AuthController::class, "register"]);
    Route::post('/login', [AuthController::class, "login"]);
});

 Route::post('/logout',[AuthController::class,"logout"])->middleware(AuthMiddleware::class);

Route::middleware(Adminmidleware::class)->prefix("category")->group(function(){

Route::get("/",[Adminmidleware::class,"index"]);
Route::post("/",[Adminmidleware::class,"store"]);
Route::put("/{id}",[Adminmidleware::class,"update"]);
Route::delete("/{id}",[Adminmidleware::class,"destroy"]);

});

Route::middleware(AuthMiddleware::class)->prefix("product")->group(function(){

Route::get("/",[ProductController::class,"index"]);
Route::post("/",[ProductController::class,"store"]);
Route::put("/{id}",[ProductController::class,"update"]);
Route::delete("/{id}",[ProductController::class,"destroy"]);
});
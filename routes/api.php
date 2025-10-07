<?php

use App\Http\Controllers\BrandController;
use App\Models\Constant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FirstConroller;
use App\Http\Controllers\ProductController;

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
Route::post('brand/create',[BrandController::class,'create']);
Route::get('brand/read',[BrandController::class,'read']);
Route::post('brand/update/{id}',[BrandController::class,'update']);
Route::post('brand/delete/{id}',[BrandController::class,'delete']);

Route::post('category/create',[CategoryController::class,'create']);
Route::get('category/read',[CategoryController::class,'read']);
Route::post('category/update/{id}',[CategoryController::class,'update']);
Route::post('category/delete/{id}',[CategoryController::class,'delete']);

Route::post('product/create',[ProductController::class,'create']);
Route::get('product/read',[ProductController::class,'read']);
Route::post('product/update/{id}',[ProductController::class,'update']);
Route::post('product/delete/{id}',[ProductController::class,'delete']);

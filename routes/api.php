<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TestController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('login',[AuthController::class, 'login'])->name('login');

Route::group(['middleware'=>'auth:sanctum'], function() {
    Route::get('test',[TestController::class, 'index'])->name('test')->middleware(['check.category.time', 'check.question.submission']);
    Route::post('teststore',[TestController::class, 'store'])->name('teststore')->middleware('check.question.submission');
    Route::get('getTime',[TestController::class, 'getTime'])->name('getTime')->middleware(['check.category.time', 'check.question.submission']);
    Route::post('uploadPicture',[TestController::class, 'uploadPicture'])->name('uploadPicture')->middleware(['check.question.submission']);
    Route::get('logout',[TestController::class, 'logout'])->name('logout');

});


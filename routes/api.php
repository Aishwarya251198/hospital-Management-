<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\API\AppointmentApiController;
use App\Http\Controllers\API\UserApiController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('show',[AppointmentApiController::class,'show']);
Route::post('overview',[AppointmentApiController::class,'overview']);
Route::post('visit',[AppointmentApiController::class,'visit']);
Route::post('lab',[AppointmentApiController::class,'lab']);
Route::post('timeline',[AppointmentApiController::class,'timeline']);
Route::post('live',[AppointmentApiController::class,'live']);

<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomizationController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StatusController;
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
Route::resource('agendas',AgendaController::class);
Route::resource('appointments',AppointmentController::class);
Route::resource('businesses',BusinessController::class);
Route::resource('categories',CategoryController::class);
Route::resource('customizations', CustomizationController::class);
Route::resource('plans', PlanController::class);
Route::resource('roles', RoleController::class);
Route::resource('services', ServiceController::class);
Route::resource('statuses', StatusController::class);
Route::resource('users', UserController::class);

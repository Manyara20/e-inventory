<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\makes\DeviceMakeController;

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


// Route::get('/mak/in/dex', [DeviceMakeController::class, 'index'])->name('mak.in.dex');
// Route::post('/add/mak', [DeviceMakeController::class, 'addmake'])->name('add.mak');
// Route::get('/getmakeList', [DeviceMakeController::class, 'getmakeList'])->name('get.make.List');
// Route::post('/get/make/Details', [DeviceMakeController::class, 'getmakeDetails'])->name('get.make.Details');
// Route::post('/updatemakeDetails', [DeviceMakeController::class, 'updatemakeDetails'])->name('update.make.details');
// Route::post('/deletemake', [DeviceMakeController::class, 'deletemake'])->name('delete.make');
// Route::post('/delete/Selected/make', [DeviceMakeController::class, 'deleteSelectedmake'])->name('delete.Selected.make');

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

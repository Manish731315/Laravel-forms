<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [FormController::class, 'index']);
Route::post('/user-data', [FormController::class, 'userData'])->name('user.data');
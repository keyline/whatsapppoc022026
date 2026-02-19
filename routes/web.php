<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [UserController::class, 'list'])->name('users.list');
Route::get('/add', [UserController::class, 'add'])->name('users.add');
Route::post('/add', [UserController::class, 'add']);

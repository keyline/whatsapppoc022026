<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::post('/user_data_fetch', [UserController::class, 'fetch']);
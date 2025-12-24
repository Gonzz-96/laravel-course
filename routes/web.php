<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\JobController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

// this just resolves the custom HTTP methods and maps
// them with the controller perspective methods.
// even when that happens, the controller can have more
// methods as we want.
Route::resource('jobs', JobController::class);

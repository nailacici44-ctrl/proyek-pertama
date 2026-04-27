<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParfumController;

Route::resource('parfum', ParfumController::class);

Route::get('/', function () {
    return view('welcome');
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChirpController;
/*

# Did the function of the controller 
Route::get('/', function () {
    return view('home');
});*/

Route::get('/', [ChirpController::class, 'index']);





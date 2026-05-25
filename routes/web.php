<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/events', [EventController::class, 'store']);
Route::get('/events',[EventController::class,'index']);
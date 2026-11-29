<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\PeopleController;
use bootstrap\app;

//Route::get('/', function () {return view('welcome');});

//Route::get('/hello', [HelloController::class, 'index'])->name('hello');

//Route::get('/hello', [HelloController::class, 'index'])->middleware('MyMW');

//Route::get('/hello/{id}', [HelloController::class, 'index'])->middleware('MyMW');

Route::get('/people/{id?}', [PeopleController::class, 'index']);
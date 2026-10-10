<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;

//Route::get('/', function () {return view('welcome');});

//Route::get('/hello', [HelloController::class, 'index'])->name('hello');

Route::get('/hello/{id}', [HelloController::class, 'index']);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SinoptikController;


Route::get('/', [SinoptikController::class, 'show'])->name('sinoptik.show');

<?php

use App\Http\Controllers\AdDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdDataController::class, 'index'])->name('ad-data.index');

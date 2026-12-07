<?php

use App\Http\Controllers\LimitController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LimitController::class, 'index']);

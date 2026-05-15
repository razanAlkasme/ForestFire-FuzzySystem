<?php

use App\Http\Controllers\FireExpertController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FireExpertController::class, 'index']);
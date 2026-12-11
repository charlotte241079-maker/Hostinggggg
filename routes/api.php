<?php

use App\Http\Controllers\MateriModulController;
use Illuminate\Support\Facades\Route;

Route::get('/v1/materi', [MateriModulController::class, 'apiIndex']);
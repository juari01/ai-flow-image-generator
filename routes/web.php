<?php

use App\Http\Controllers\FlowController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FlowController::class, 'index'])->name('flow.index');
Route::post('/generate', [FlowController::class, 'generate'])->name('flow.generate');

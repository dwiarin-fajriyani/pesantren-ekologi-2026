<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SmarttrenController;

Route::get('/', [SmarttrenController::class, 'index']);
Route::post('/search', [SmarttrenController::class, 'search'])->name('search');
Route::get('/download/{id}', [SmarttrenController::class, 'download'])->name('download');

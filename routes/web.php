<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WikiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [WikiController::class, 'index'])->name('welcome');
Route::get('/create', [WikiController::class, 'create'])->name('wiki.create');
Route::post('/store', [WikiController::class, 'store'])->name('wiki.store');
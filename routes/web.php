<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// 1. Landing Page
Route::view('/', 'landing')->name('landing');

// 2. Static Page (Mission Statement)
Route::view('/mission', 'mission')->name('mission');

// 3 & 4. Transaction Routes (Index & Create)
Route::resource('transactions', TransactionController::class);

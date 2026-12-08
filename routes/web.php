<?php

use App\Http\Controllers\BirthdayController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BirthdayController::class, 'index'])->name('birthday.index');
Route::post('/kirim-ucapan', [BirthdayController::class, 'store'])->name('birthday.store');

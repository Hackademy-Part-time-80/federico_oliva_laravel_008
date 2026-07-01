<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageController;
use App\Http\Controllers\BookController;

Route::get('/', [PageController::class, 'home'])->name('homepage');

Route::get('/chi-sono', [PageController::class, 'chisono'])->name('about');

Route::get('/contatti', [PageController::class, 'contact'])->name('contact');

Route::get('/lista-libri', [BookController::class, 'index'])->name('showbook');
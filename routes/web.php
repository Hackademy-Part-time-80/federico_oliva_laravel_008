<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageController;
use App\Http\Controllers\BookController;

Route::get('/', [PageController::class, 'home'])->name('homepage');

Route::get('/chi-sono', [PageController::class, 'chisono'])->name('about');

Route::get('/contatti', [PageController::class, 'contact'])->name('contact');

Route::get('/lista-libri', [BookController::class, 'index'])->name('showbook');

Route::get('/create', [BookController::class, 'create'])->name('create');

Route::post('/libro-salvato', [BookController::class, 'store'])->name('store');
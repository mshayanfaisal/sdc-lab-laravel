<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

use App\Http\Controllers\TestController;

Route::get('/', [TestController::class, 'info'])->name('info');
Route::get('/students', [TestController::class, 'students'])->name('students');
Route::get('/product', [TestController::class, 'product'])->name('product');
Route::get('/profile', [TestController::class, 'profile'])->name('profile');
Route::get('/contact', [TestController::class, 'showForm'])->name('contact');
Route::post('/contact/submit', [TestController::class, 'handleForm'])->name('contact.submit');
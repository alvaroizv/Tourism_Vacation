<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\VacationController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

Route::get('/',[VacationController::class, 'main'])->name('vacation.main');

Route::resource('vacation', VacationController::class);

Route::get('list',[VacationController::class, 'list'])->name('vacation.list');

Route::delete('/images/{image}', [ImageController::class, 'destroy'])->name('image.destroy');

Route::resource('booking', BookingController::class);
Route::resource('comment', CommentController::class);
Route::resource('user', UserController::class);


Auth::routes(['verify' => true]);
Route::get('home', [HomeController::class, 'index'])->name('home');
Route::get('home/edit', [HomeController::class, 'edit'])->name('home.edit');
Route::put('home', [HomeController::class, 'update'])->name('home.update');

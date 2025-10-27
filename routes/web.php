<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\MotorcyclesController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cars', [CarsController::class, 'index'])->name('cars');
Route::get('/motorcycles', [MotorcyclesController::class, 'index'])->name('motorcycles');
Route::get('/vehicle/{id}', [DetailController::class, 'show'])->name('vehicle.detail');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

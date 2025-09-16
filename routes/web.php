<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GiftController;

Route::get('/', [GiftController::class, 'index'])->name('gifts.index');
Route::get('/gifts/create', [GiftController::class, 'create'])->name('gifts.create');
Route::post('/gifts', [GiftController::class, 'store'])->name('gifts.store');
Route::get('/gifts/{gift}/edit', [GiftController::class, 'edit'])->name('gifts.edit');
Route::put('/gifts/{gift}', [GiftController::class, 'update'])->name('gifts.update');
Route::delete('/gifts/photos/{photo}', [GiftController::class, 'deletePhoto'])->name('gifts.photos.delete');


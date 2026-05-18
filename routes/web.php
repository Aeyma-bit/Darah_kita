<?php

use App\Http\Controllers\DonorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DonorController::class, 'index'])->name('home');
Route::get('/daftar', [DonorController::class, 'daftarPage'])->name('daftar');
Route::post('/daftar', [DonorController::class, 'store'])->name('donor.store');
Route::get('/donors', [DonorController::class, 'donorList'])->name('donor.list');

Route::get('/donor/{id}/edit', [DonorController::class, 'edit'])->name('donor.edit');
Route::put('/donor/{id}', [DonorController::class, 'update'])->name('donor.update');
Route::delete('/donor/{id}', [DonorController::class, 'delete'])->name('donor.delete');
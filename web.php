<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankSampahController;

Route::get('/', [BankSampahController::class, 'index'])
    ->name('dashboard');


Route::post('/nasabah', [BankSampahController::class, 'storeCustomer'])
    ->name('nasabah.store');

Route::delete('/nasabah/{id}', [BankSampahController::class, 'deleteCustomer'])
    ->name('nasabah.delete');


Route::post('/sampah', [BankSampahController::class, 'storeWaste'])
    ->name('sampah.store');

Route::delete('/sampah/{id}', [BankSampahController::class, 'deleteWaste'])
    ->name('sampah.delete');


Route::post('/transaksi', [BankSampahController::class, 'storeTransaction'])
    ->name('transaksi.store');

Route::delete('/transaksi/{id}', [BankSampahController::class, 'deleteTransaction'])
    ->name('transaksi.delete');
<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\FlashSaleController;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', function () {
    return redirect()->route('flash-sale.index');
});

Route::prefix('flash-sale')->name('flash-sale.')->group(function () {
    Route::get('/', [FlashSaleController::class, 'index'])->name('index');
    Route::post('/store', [FlashSaleController::class, 'store'])->name('store');
    Route::post('/buy', [FlashSaleController::class, 'buy'])->name('buy');
    Route::post('/simulate', [FlashSaleController::class, 'simulateBatch'])->name('simulate');
    Route::post('/reset', [FlashSaleController::class, 'reset'])->name('reset');
});


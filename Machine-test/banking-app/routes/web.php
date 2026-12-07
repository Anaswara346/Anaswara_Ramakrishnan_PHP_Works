<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankController;

Route::get('/', function () {
   return redirect()->route('login');
});


Route::middleware('guest')->group(function() {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
    
});


Route::middleware('auth')->group(function() {
    Route::get('/index', [BankController::class, 'index'])
        ->name('index');

    Route::get('/deposit', [BankController::class, 'showDeposit'])
        ->name('deposit');

    Route::post('/deposit', [BankController::class, 'deposit'])
        ->name('deposit.store');

    Route::get('/withdraw', [BankController::class, 'showWithdraw'])
        ->name('withdraw');
        
    Route::post('/withdraw', [BankController::class, 'withdraw'])
        ->name('withdraw.store');

    Route::get('/transfer', [BankController::class, 'showTransfer'])
        ->name('transfer');

    Route::post('/transfer', [BankController::class, 'transfer'])
        ->name('transfer.store');

    Route::get('/statement', [BankController::class, 'statement'])
        ->name('statement');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
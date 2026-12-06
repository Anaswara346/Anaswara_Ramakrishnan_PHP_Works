<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Public routes
// Authentication

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLogin']) 
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    // create the form
    Route::get('/students/create', [StudentController::class, 'create'])
        ->name('students.create');

    // Store
    Route::post('/students', [StudentController::class,'store'])
        ->name('students.store');

    // To show individual student
    Route::get('/students/{id}', [StudentController::class,'show'])
        ->name('students.show');
        
    // Edit
    Route::get('/students/{id}/edit' , [StudentController::class, 'edit'])
        ->name('students.edit');

    // Update
    Route::put('/students/{id}', [StudentController::class, 'update'])
        ->name('students.update');

    // Delete
    Route::delete('/students/{id}', [StudentController::class, 'destroy'])
        ->name('students.destroy');



    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Route::get('/', function () {
//     return view('welcome');
// });


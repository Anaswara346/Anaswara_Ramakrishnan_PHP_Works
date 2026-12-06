<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


// Defines a route that responds to an HTTP GET request
// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/tasks',[TaskController::class, 'index'])
        ->name('tasks.index');

Route::get('/tasks/create' , [TaskController::class, 'create'])
        ->name('tasks.create');

Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');

Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
    ->name('tasks.edit');
// update the task
Route::put('/tasks/{task}', [TaskController::class, 'update'])
    ->name('tasks.update');

Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('tasks.destroy');

Route::patch('/tasks/{task}/toggle-status', [TaskController::class, 'togglestatus']) 
    ->name('tasks.toggleStatus'); 

Route::get('/dashboard', [TaskController::class, 'dashboard']) 
    ->name('dashboard');
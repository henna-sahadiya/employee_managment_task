<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EmployeeController;

Auth::routes();

// Language
Route::get('index/{locale}', [App\Http\Controllers\HomeController::class, 'lang']);

// Root
Route::get('/', [App\Http\Controllers\HomeController::class, 'root'])->name('root');

// Profile
Route::post('/update-profile/{id}', [App\Http\Controllers\HomeController::class, 'updateProfile'])->name('updateProfile');
Route::post('/update-password/{id}', [App\Http\Controllers\HomeController::class, 'updatePassword'])->name('updatePassword');


// *** AUTHENTICATED ROUTES ***
Route::middleware('auth')->group(function () {

    // EMPLOYEES
   Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/list', [EmployeeController::class, 'list'])->name('employees.list');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');

    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');

    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);
});


// *** KEEP THIS AT THE VERY BOTTOM ***
Route::get('{any}', [App\Http\Controllers\HomeController::class, 'index'])
    ->where('any', '.*');

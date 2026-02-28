<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('employees', EmployeeController::class);
Route::get('employees-export', [EmployeeController::class, 'export'])->name('employees.export');
Route::post('employees/{employee}/restore', [EmployeeController::class, 'restore'])->name('employees.restore');
Route::post('employees/{employee}/force-delete', [EmployeeController::class, 'forceDelete'])->name('employees.force-delete');

Route::resource('departments', DepartmentController::class);
Route::post('departments/{department}/restore', [DepartmentController::class, 'restore'])->name('departments.restore');
Route::post('departments/{department}/force-delete', [DepartmentController::class, 'forceDelete'])->name('departments.force-delete');

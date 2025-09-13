<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SchoolClassController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [Homecontroller::class, 'index']);

Route::get('/about', [Homecontroller::class, 'about']);

Route::get('/dashboard', [DashboardController::class, 'index']);

//Teachers Routes
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
route::get('/teachers/create', [TeacherController::class, 'create']);
route::post('/teachers', [TeacherController::class, 'store']);
Route::get('/teachers/{teacher}', [TeacherController::class, 'show']);
Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit']);
Route::put('/teachers/{teacher}', [TeacherController::class, 'update']);
Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy']);

//Students Routes
Route::resource('students', StudentController::class);

// School Clsss Routes
Route::resource('school-classes', SchoolClassController::class);

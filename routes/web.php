<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
Route::resource('attendances', AttendanceController::class)->only(['index', 'create', 'store']);

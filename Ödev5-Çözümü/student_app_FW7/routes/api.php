<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; // Make sure to import the controller

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Routes for Students
Route::get('students', [StudentController::class, 'apiIndex']);
Route::post('students', [StudentController::class, 'apiStore']);
Route::get('students/{student}', [StudentController::class, 'apiShow']);
Route::put('students/{student}', [StudentController::class, 'apiUpdate']);
Route::delete('students/{student}', [StudentController::class, 'apiDestroy']);
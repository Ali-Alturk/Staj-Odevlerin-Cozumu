<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; 

// Route to display all students (Read) with sorting, pagination, and search
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// Route to display the form for creating a new student
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');

// Route to handle storing a new student (Create)
Route::post('/students', [StudentController::class, 'store'])->name('students.store');

// Route to display the form for editing an existing student (populated with data)
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');

// Route to handle updating an existing student (Update)
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');

// Route to handle deleting a student (Delete)
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

// Optional: Redirect root URL to students list
Route::get('/', function () {
    return redirect()->route('students.index');
});
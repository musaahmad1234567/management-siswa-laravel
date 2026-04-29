<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});

// students routes
// Display a listing of students
Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
// Show the form for creating a new student
Route::get('/students/create', [StudentsController::class, 'create'])->name('students.create');
//Store a student in the students table
Route::post('/students', [StudentsController::class, 'store'])->name('students.store');
// Display the specified student
Route::get('/students/{student}', [StudentsController::class, 'show'])->name('students.show');
// Show the form for editing the specified student
Route::get('/students/{student}/edit', [StudentsController::class, 'edit'])->name('students.edit');
// Update the specified student in the students table
Route::put('/students/{student}', [StudentsController::class, 'update'])->name('students.update');
// Remove the specified student from the students table
Route::delete('/students/{student}', [StudentsController::class, 'destroy'])->name('students.destroy');

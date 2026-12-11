<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route('classrooms.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // CRUD Kelas & Siswa
    Route::resource('classrooms', ClassroomController::class)->except(['create', 'edit']);
    Route::post('classrooms/join', [ClassroomController::class, 'join'])
        ->middleware('role:murid')->name('classrooms.join');
    Route::delete('classrooms/{classroom}/students/{user}', [ClassroomController::class, 'removeStudent'])
        ->name('classrooms.students.remove');

    // CRUD Materi & Tugas
    Route::resource('classrooms.materials', MaterialController::class)
        ->shallow()->only(['store', 'update', 'destroy']);

    // CRUD Pengumpulan Tugas Murid
    Route::post('materials/{material}/submissions', [SubmissionController::class, 'store'])
        ->middleware('role:murid')->name('submissions.store');
    Route::delete('submissions/{submission}', [SubmissionController::class, 'destroy'])
        ->middleware('role:murid')->name('submissions.destroy');

    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

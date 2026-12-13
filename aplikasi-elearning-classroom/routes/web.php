<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

// Halaman Landing Page Utama (Publik)
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('classrooms.index');
    })->name('dashboard');

    // Manajemen Kelas
    Route::get('/classrooms', [ClassroomController::class, 'index'])->name('classrooms.index');
    Route::post('/classrooms', [ClassroomController::class, 'store'])->middleware('role:pengajar')->name('classrooms.store');
    Route::get('/classrooms/{classroom}', [ClassroomController::class, 'show'])->name('classrooms.show');
    Route::put('/classrooms/{classroom}', [ClassroomController::class, 'update'])->middleware('role:pengajar')->name('classrooms.update');
    Route::delete('/classrooms/{classroom}', [ClassroomController::class, 'destroy'])->middleware('role:pengajar')->name('classrooms.destroy');

    // Gabung Kelas, Kolaborasi Pengajar & Manajemen Anggota
    Route::post('/classrooms/join', [ClassroomController::class, 'join'])->middleware('role:murid')->name('classrooms.join');
    Route::post('/classrooms/{classroom}/co-teachers', [ClassroomController::class, 'addCoTeacher'])->middleware('role:pengajar')->name('classrooms.co-teachers.store');
    Route::delete('/classrooms/{classroom}/students/{user}', [ClassroomController::class, 'removeStudent'])->name('classrooms.students.remove');

    // Materi, Tugas & Pengumuman
    Route::post('/classrooms/{classroom}/materials', [MaterialController::class, 'store'])->middleware('role:pengajar')->name('classrooms.materials.store');
    Route::put('/materials/{material}', [MaterialController::class, 'update'])->middleware('role:pengajar')->name('materials.update');
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->middleware('role:pengajar')->name('materials.destroy');
    Route::post('/materials/{material}/complete', [MaterialController::class, 'toggleComplete'])->middleware('role:murid')->name('materials.complete');

    // Pengumpulan Tugas & Penilaian
    Route::post('/materials/{material}/submissions', [SubmissionController::class, 'store'])->middleware('role:murid')->name('submissions.store');
    Route::patch('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])->middleware('role:pengajar')->name('submissions.grade');
    Route::delete('/submissions/{submission}', [SubmissionController::class, 'destroy'])->middleware('role:murid')->name('submissions.destroy');

    // Komentar Timbal Balik Privat per Submission
    Route::post('/submissions/{submission}/comments', [CommentController::class, 'store'])->name('submissions.comments.store');

    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
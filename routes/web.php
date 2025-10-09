<?php

use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\KontakController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;

/* Route Bawaan */
// Route::get('/', function () {
//     return view('welcome');
// });

/* Route Lama */
// Route::get('/', function () {
//     return view('beranda');
// });

// // Halaman Beranda (default)
// Route::get('/', [ProfilController::class, 'index'])->name('beranda');

// Halaman profil & kontak


Route::get('/profil', [ProfilController::class, 'index']);
Route::get('/kontak', [KontakController::class, 'index']); 
Route::get('/student', [StudentController::class, 'index']); 
Route::get('/guardian', [GuardianController::class, 'index']); 
Route::get('/classroom', [ClassroomController::class, 'index']); 
Route::get('/teacher', [TeacherController::class, 'index']); 
Route::get('/subject', [SubjectController::class, 'index']); 

Route::get('/home',[HomeController::class, 'index']);

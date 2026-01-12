<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;


Route::get('/quiz', [QuizController::class, 'index']);
Route::post('/save-score', [QuizController::class, 'saveScore'])->name('save.score'); // Pastikan ini ada
Route::get('/', [QuizController::class, 'index']);

// Route Admin
Route::get('/admin', [QuizController::class, 'adminIndex']);
Route::post('/admin/store', [QuizController::class, 'storeQuestion'])->name('admin.store');
Route::delete('/admin/delete/{id}', [QuizController::class, 'deleteQuestion'])->name('admin.delete');

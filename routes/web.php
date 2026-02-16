<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\DownloadController;
use Illuminate\Support\Facades\Route;

// Assessment Routes
Route::get('/', [AssessmentController::class, 'index'])->name('assessment.index');
Route::post('/assessment/submit', [AssessmentController::class, 'submit'])->name('assessment.submit');
Route::get('/result', [AssessmentController::class, 'result'])->name('assessment.result');
Route::get('/form', [AssessmentController::class, 'form'])->name('assessment.form');
Route::post('/form/submit', [AssessmentController::class, 'submitForm'])->name('assessment.submitForm');
Route::get('/download', [AssessmentController::class, 'download'])->name('assessment.download');


Route::get('/download-ebook', [DownloadController::class, 'ebook'])
    ->name('download.ebook');
    
Route::get('/download-cv', [DownloadController::class, 'cv'])->name('download.cv');
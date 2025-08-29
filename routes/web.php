<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pdf-viewer', [PDFController::class, 'viewer'])->name('pdf.viewer');
Route::post('/pdf/upload', [PDFController::class, 'upload'])->name('pdf.upload');
Route::get('/pdf/serve/{filename}', [PDFController::class, 'serve'])->name('pdf.serve');

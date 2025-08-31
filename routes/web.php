<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;

Route::get('/', function () {
    return view('welcome');
});

// Rotas para o visualizador de PDF
Route::get('/pdf', [PdfController::class, 'index'])->name('pdf.viewer');
Route::get('/pdf/{filename?}', [PdfController::class, 'show'])->name('pdf.show');

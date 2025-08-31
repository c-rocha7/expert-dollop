<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PdfController extends Controller
{
    /**
     * Exibe a página principal do visualizador de PDF
     */
    public function index(): \Illuminate\View\View
    {
        return view('pdf.viewer');
    }

    /**
     * Carrega um PDF específico
     */
    public function show(Request $request, string $filename = null): \Illuminate\View\View
    {
        $pdfPath = $filename ? "/storage/pdfs/{$filename}" : null;

        return view('pdf.viewer', compact('pdfPath'));
    }
}

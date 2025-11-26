<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function generatePdf()
    {
        // Obtener datos para el PDF (puedes ajustar esta consulta según tus necesidades)
        // $data = [
        // ];

        // Generar el PDF usando la vista
        $pdf = Pdf::loadView('layouts.PDF.pdf.pdfCarta');

        // Devolver el PDF como respuesta para visualizarlo en el navegador
        return $pdf->stream('carta.pdf');
    }

}

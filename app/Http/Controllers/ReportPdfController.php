<?php

namespace App\Http\Controllers;

use App\Services\ReportsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ReportPdfController extends Controller
{
    public function show(ReportsService $reports): Response
    {
        $pdf = Pdf::loadView('pdf.report', $reports->summary());

        return $pdf->stream('reporte-'.now()->format('Y-m-d').'.pdf');
    }
}

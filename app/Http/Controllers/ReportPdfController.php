<?php

namespace App\Http\Controllers;

use App\Services\ReportsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReportPdfController extends Controller
{
    public function show(ReportsService $reports): Response
    {
        Gate::authorize('manage', Auth::user()->currentTeam);

        $pdf = Pdf::loadView('pdf.report', $reports->summary());

        return $pdf->stream('reporte-'.now()->format('Y-m-d').'.pdf');
    }
}

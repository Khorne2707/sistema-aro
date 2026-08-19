<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ProposalPdfController extends Controller
{
    public function show(Proposal $proposal): Response
    {
        $pdf = Pdf::loadView('pdf.proposal', ['proposal' => $proposal]);

        return $pdf->stream(str($proposal->title)->slug().'.pdf');
    }
}

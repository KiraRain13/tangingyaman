<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\beneficiariesReport;

class PDFController extends Controller
{
    /**
     * Write code on Method
     * 
     * @return response()
     */
    public function generate_pdf(Request $request)
    {
        $report = beneficiariesReport::find($request->printReportID);

        $data = [
            'beneficiariesReportID' => $report->beneficiariesReportID,
            'partnerName' => $report->partner->partnerName,
            'email' => $report->partner->user->email,
            'reportCreatedAt' => $report->reportCreatedAt,
            'handlerName' => $report->partner->handlerName,
            'disasterCategory' => $report->disasterCategory,
            'disasterName' => $report->disasterName,
            'reportContent' => $report->reportContent
        ];

        $pdf = Pdf::loadView('layout.pdf', $data);

        $filename = "beneficiary-report-" . $request->printReportID . ".pdf";

        return $pdf->download($filename);
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\AuditReportService;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Vehicle Audit Report View
     */
    public function show($vehicleId, AuditReportService $service)
    {
        $data = $service->generateVehicleReport($vehicleId);

        return view('reports.vehicle_audit', $data);
    }
    public function downloadPdf($vehicleId, AuditReportService $service)
    {
        $data = $service->generateVehicleReport($vehicleId);

        $pdf = Pdf::loadView('reports.vehicle_audit', $data);

        return $pdf->download('vehicle-audit-report.pdf');
    }
}
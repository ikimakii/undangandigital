<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportExportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, ReportExportService $service): View
    {
        $eventId = $request->filled('event_id') ? $request->integer('event_id') : null;
        $data = $service->buildReportData($eventId);

        return view('admin.reports.index', $data);
    }

    public function exportExcel(Request $request, ReportExportService $service): StreamedResponse
    {
        $eventId = $request->filled('event_id') ? $request->integer('event_id') : null;

        return $service->exportExcel($eventId);
    }

    public function exportPdf(Request $request, ReportExportService $service): Response
    {
        $eventId = $request->filled('event_id') ? $request->integer('event_id') : null;

        return $service->exportPdf($eventId);
    }
}

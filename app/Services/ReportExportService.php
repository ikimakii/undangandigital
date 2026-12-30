<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Invitation;
use App\Models\Rsvp;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportService
{
    /**
     * @return array{
     *   selectedEvent: ?Event,
     *   events: \Illuminate\Database\Eloquent\Collection<int, Event>,
     *   reportStats: array<string, int>,
     *   invitations: \Illuminate\Database\Eloquent\Collection<int, Invitation>,
     *   unconfirmedInvitations: \Illuminate\Database\Eloquent\Collection<int, Invitation>
     * }
     */
    public function buildReportData(?int $eventId = null): array
    {
        $events = Event::query()->orderByDesc('event_date')->get(['id', 'event_name', 'event_date', 'location_name']);
        $selectedEvent = $eventId !== null ? Event::query()->with('template')->findOrFail($eventId) : null;

        $invQuery = Invitation::query()
            ->with(['guest', 'rsvp', 'event:id,event_name,event_date'])
            ->when($selectedEvent, fn ($q) => $q->where('event_id', $selectedEvent->id));

        $invitations = $invQuery->latest()->get();

        $rsvpSummary = Rsvp::query()
            ->when($selectedEvent, fn ($q) => $q->where('event_id', $selectedEvent->id))
            ->selectRaw("
                COUNT(*) as confirmed_rsvps,
                SUM(CASE WHEN status = 'attending' THEN 1 ELSE 0 END) as attending_rsvps,
                SUM(CASE WHEN status = 'not_attending' THEN 1 ELSE 0 END) as not_attending_rsvps,
                SUM(CASE WHEN status = 'uncertain' THEN 1 ELSE 0 END) as uncertain_rsvps,
                COALESCE(SUM(CASE WHEN status = 'attending' THEN total_guests ELSE 0 END), 0) as attending_guests
            ")
            ->first();

        $totalRecipients = $invitations->count();
        $sentInvitations = $invitations->where('delivery_status', 'sent')->count();
        $openedInvitations = $invitations->whereNotNull('opened_at')->count();
        $unconfirmedInvitations = $invitations->filter(fn (Invitation $inv) => $inv->rsvp === null)->values();

        $reportStats = [
            'total_recipients' => $totalRecipients,
            'sent_invitations' => $sentInvitations,
            'opened_invitations' => $openedInvitations,
            'confirmed_rsvps' => (int) ($rsvpSummary->confirmed_rsvps ?? 0),
            'attending_rsvps' => (int) ($rsvpSummary->attending_rsvps ?? 0),
            'not_attending_rsvps' => (int) ($rsvpSummary->not_attending_rsvps ?? 0),
            'uncertain_rsvps' => (int) ($rsvpSummary->uncertain_rsvps ?? 0),
            'attending_guests' => (int) ($rsvpSummary->attending_guests ?? 0),
            'unconfirmed_count' => $unconfirmedInvitations->count(),
        ];

        return compact('selectedEvent', 'events', 'reportStats', 'invitations', 'unconfirmedInvitations');
    }

    public function exportExcel(?int $eventId = null): StreamedResponse
    {
        $data = $this->buildReportData($eventId);
        $stats = $data['reportStats'];
        $selectedEvent = $data['selectedEvent'];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kehadiran');

        $title = $selectedEvent
            ? "LAPORAN UNDANGAN & KEHADIRAN — {$selectedEvent->event_name}"
            : 'LAPORAN KESELURUHAN UNDANGAN DIGITAL SRIWIJAYA INVITE';

        $rows = [
            [$title],
            ['Dicetak pada: ' . now()->translatedFormat('d F Y H:i') . ' WIB'],
            [],
            ['RINGKASAN STATISTIK', 'JUMLAH'],
            ['Total Penerima Undangan', $stats['total_recipients']],
            ['Total Undangan Dikirim', $stats['sent_invitations']],
            ['Total Undangan Dibuka', $stats['opened_invitations']],
            ['Total Konfirmasi RSVP', $stats['confirmed_rsvps']],
            ['Total Tamu Akan Hadir (Orang)', $stats['attending_guests']],
            ['Total Konfirmasi Tidak Hadir', $stats['not_attending_rsvps']],
            ['Total Belum Bisa Memastikan', $stats['uncertain_rsvps']],
            ['Total Belum Memberikan Konfirmasi', $stats['unconfirmed_count']],
            [],
            ['No', 'Nama Penerima', 'Acara', 'Kategori', 'Kode Unik', 'Status Kirim', 'Dibuka', 'Status RSVP', 'Jumlah Tamu Hadir', 'Waktu Konfirmasi'],
        ];

        foreach ($data['invitations'] as $index => $inv) {
            $rsvp = $inv->rsvp;
            $rows[] = [
                $index + 1,
                $inv->guest?->name ?? '-',
                $inv->event?->event_name ?? '-',
                $inv->guest?->category ?? '-',
                $inv->unique_code,
                $inv->delivery_status === 'sent' ? 'Sudah Dikirim' : 'Belum Dikirim',
                $inv->opened_at ? "Ya ({$inv->visit_count}x)" : 'Belum',
                $rsvp ? $rsvp->status_label : 'Belum Konfirmasi',
                $rsvp && $rsvp->status === 'attending' ? $rsvp->total_guests : 0,
                $rsvp?->confirmed_at ? $rsvp->confirmed_at->format('d/m/Y H:i') : '-',
            ];
        }

        GuestSpreadsheetService::writeSafeRows($sheet, $rows);

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFDF7']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '641E2B'],
            ],
        ];
        $sheet->getStyle('A4:B4')->applyFromArray($headerStyle);
        $sheet->getStyle('A14:J14')->applyFromArray($headerStyle);

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $slug = $selectedEvent ? $selectedEvent->slug : 'semua-acara';
        $filename = "laporan-kehadiran-{$slug}.xlsx";

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf(?int $eventId = null): Response
    {
        $data = $this->buildReportData($eventId);
        $slug = $data['selectedEvent'] ? $data['selectedEvent']->slug : 'semua-acara';

        $pdf = Pdf::loadView('admin.reports.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download("laporan-kehadiran-{$slug}.pdf");
    }
}

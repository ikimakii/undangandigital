<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestSpreadsheetService
{
    public function __construct(
        private readonly InvitationCodeGenerator $codeGenerator
    ) {
    }

    public static function normalizeWhatsapp(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '08')) {
            return mb_substr('62' . substr($digits, 1), 0, 30);
        }

        if (str_starts_with($digits, '8')) {
            return mb_substr('62' . $digits, 0, 30);
        }

        return mb_substr($digits, 0, 30);
    }

    public static function sanitizeSpreadsheetString(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     */
    public static function writeSafeRows(Worksheet $sheet, array $rows, int $startRow = 1): void
    {
        foreach ($rows as $rowOffset => $row) {
            $excelRow = $startRow + $rowOffset;
            foreach (array_values($row) as $colIndex => $value) {
                if ($value === null) {
                    continue;
                }
                $coord = Coordinate::stringFromColumnIndex($colIndex + 1) . $excelRow;
                if (is_int($value) || is_float($value)) {
                    $sheet->setCellValueExplicit($coord, $value, DataType::TYPE_NUMERIC);
                } else {
                    $sheet->setCellValueExplicit(
                        $coord,
                        self::sanitizeSpreadsheetString((string) $value),
                        DataType::TYPE_STRING
                    );
                }
            }
        }
    }

    /**
     * @return array{imported:int, skipped:int}
     */
    public function import(Event $event, UploadedFile $file): array
    {
        $reader = IOFactory::createReaderForFile($file->getRealPath());
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($file->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);

        $imported = 0;
        $skipped = 0;

        DB::transaction(function () use ($event, $rows, &$imported, &$skipped): void {
            foreach ($rows as $index => $row) {
                $firstCol = trim((string) ($row[0] ?? ''));

                if ($index === 0 && $this->looksLikeHeader($firstCol)) {
                    continue;
                }

                if ($firstCol === '') {
                    $skipped++;
                    continue;
                }

                $whatsapp = self::normalizeWhatsapp(isset($row[1]) ? (string) $row[1] : null);
                $category = trim((string) ($row[2] ?? '')) ?: 'Umum';
                $address = trim((string) ($row[3] ?? '')) ?: null;
                $paxRaw = (int) ($row[4] ?? 2);
                $allocatedPax = max(1, min(20, $paxRaw > 0 ? $paxRaw : 2));

                $guest = Guest::query()->create([
                    'event_id' => $event->id,
                    'name' => mb_substr($firstCol, 0, 255),
                    'whatsapp' => $whatsapp,
                    'category' => mb_substr($category, 0, 60),
                    'address_or_institution' => $address ? mb_substr($address, 0, 255) : null,
                    'allocated_pax' => $allocatedPax,
                ]);

                Invitation::query()->create([
                    'event_id' => $event->id,
                    'guest_id' => $guest->id,
                    'unique_code' => $this->codeGenerator->generate($guest->name),
                    'delivery_status' => 'pending',
                    'is_active' => true,
                ]);

                $imported++;
            }
        });

        return [
            'imported' => $imported,
            'skipped' => $skipped,
        ];
    }

    public function downloadTemplate(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Penerima');

        $sheet->fromArray([
            ['Nama Penerima', 'Nomor WhatsApp', 'Kategori', 'Alamat / Instansi', 'Kuota Tamu'],
            ['Kms. H. Arif Budiman', '081271112233', 'VIP', 'Pemprov Sumatera Selatan', 2],
            ['Nyimas Siti Rahmah & Keluarga', '081367009988', 'Keluarga', 'Ilir Barat I, Palembang', 4],
            ['Drs. Mgs. Hendra Wijaya', '081178001122', 'Instansi', 'Bank Sumsel Babel', 2],
        ]);

        $this->styleHeaderRow($sheet, 'A1:E1');
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $this->streamSpreadsheet($spreadsheet, 'template-import-penerima-sriwijaya.xlsx');
    }

    public function exportGuests(Event $event): StreamedResponse
    {
        $guests = $event->guests()->with(['invitation.rsvp'])->orderBy('category')->orderBy('name')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Penerima');

        $rows = [[
            'No',
            'Nama Penerima',
            'Kategori',
            'Nomor WhatsApp',
            'Alamat / Instansi',
            'Kode Undangan Unik',
            'Link Undangan Personal',
            'Status Link',
            'Status Pengiriman',
            'Jumlah Kunjungan',
            'Status RSVP',
            'Jumlah Tamu Hadir',
        ]];

        foreach ($guests as $idx => $guest) {
            $inv = $guest->invitation;
            $rsvp = $inv?->rsvp;

            $rows[] = [
                $idx + 1,
                $guest->name,
                $guest->category,
                $guest->whatsapp ?? '-',
                $guest->address_or_institution ?? '-',
                $inv?->unique_code ?? '-',
                $inv ? $inv->personal_url : '-',
                $inv?->is_active ? 'Aktif' : 'Nonaktif',
                $inv?->delivery_status === 'sent' ? 'Sudah Dikirim' : 'Belum Dikirim',
                $inv?->visit_count ?? 0,
                $rsvp ? $rsvp->status_label : 'Belum Konfirmasi',
                $rsvp && $rsvp->status === 'attending' ? $rsvp->total_guests : 0,
            ];
        }

        self::writeSafeRows($sheet, $rows);
        $this->styleHeaderRow($sheet, 'A1:L1');
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'daftar-penerima-' . $event->slug . '.xlsx';

        return $this->streamSpreadsheet($spreadsheet, $filename);
    }

    private function looksLikeHeader(string $firstCol): bool
    {
        $lower = mb_strtolower($firstCol);

        return in_array($lower, ['nama', 'nama penerima', 'nama tamu', 'name', 'recipient', 'guest name'], true);
    }

    private function styleHeaderRow(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFDF7']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '641E2B'],
            ],
        ]);
    }

    private function streamSpreadsheet(Spreadsheet $spreadsheet, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}

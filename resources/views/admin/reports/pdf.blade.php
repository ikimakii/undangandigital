<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran Undangan Digital</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #382820; font-size: 11px; margin: 20px; }
        .header { border-bottom: 2px solid #641E2B; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { color: #641E2B; font-size: 18px; font-weight: bold; margin: 0; }
        .sub { color: #6b5b52; font-size: 10px; margin-top: 4px; }
        .stats-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .stats-table td { border: 1px solid #d6c5a9; background: #FFFDF7; padding: 8px 10px; width: 33.33%; }
        .stat-label { font-size: 9px; text-transform: uppercase; color: #641E2B; }
        .stat-val { font-size: 16px; font-weight: bold; margin-top: 3px; }
        h3 { color: #641E2B; font-size: 12px; margin: 14px 0 8px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #641E2B; color: #FFFDF7; text-align: left; padding: 6px 8px; font-size: 10px; }
        table.data td { border-bottom: 1px solid #e5dac8; padding: 6px 8px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">SRIWIJAYA INVITE — LAPORAN KEHADIRAN & RSVP</p>
        <p class="sub">
            {{ $selectedEvent ? 'Acara: ' . $selectedEvent->event_name . ' (' . $selectedEvent->location_name . ')' : 'Rekapitulasi Seluruh Acara' }}
            · Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
        </p>
    </div>

    <table class="stats-table">
        <tr>
            <td>
                <div class="stat-label">Total Penerima</div>
                <div class="stat-val">{{ $reportStats['total_recipients'] }}</div>
            </td>
            <td>
                <div class="stat-label">Telah Membuka Undangan</div>
                <div class="stat-val">{{ $reportStats['opened_invitations'] }}</div>
            </td>
            <td>
                <div class="stat-label">Total Konfirmasi RSVP</div>
                <div class="stat-val">{{ $reportStats['confirmed_rsvps'] }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="stat-label">Total Tamu Akan Hadir</div>
                <div class="stat-val">{{ $reportStats['attending_guests'] }} Orang</div>
            </td>
            <td>
                <div class="stat-label">Konfirmasi Tidak Hadir</div>
                <div class="stat-val">{{ $reportStats['not_attending_rsvps'] }}</div>
            </td>
            <td>
                <div class="stat-label">Belum Konfirmasi</div>
                <div class="stat-val">{{ $reportStats['unconfirmed_count'] }}</div>
            </td>
        </tr>
    </table>

    <h3>Daftar Penerima & Status Kehadiran</h3>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penerima</th>
                <th>Kategori</th>
                <th>Kode Unik</th>
                <th>Dibuka</th>
                <th>Status RSVP</th>
                <th>Jml Hadir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invitations as $idx => $inv)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $inv->guest?->name }}</td>
                    <td>{{ $inv->guest?->category }}</td>
                    <td>{{ $inv->unique_code }}</td>
                    <td>{{ $inv->opened_at ? $inv->visit_count . 'x' : 'Belum' }}</td>
                    <td>{{ $inv->rsvp ? $inv->rsvp->status_label : 'Belum Konfirmasi' }}</td>
                    <td>{{ $inv->rsvp && $inv->rsvp->status === 'attending' ? $inv->rsvp->total_guests : 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

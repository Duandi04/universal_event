<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10pt; color: #333; margin: 0; padding: 40px; }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #2563eb; padding-bottom: 20px; }
        .header h1 { font-size: 18pt; margin: 0 0 5px; color: #1e3a8a; }
        .header p { font-size: 10pt; margin: 0; color: #64748b; font-weight: bold; text-transform: uppercase; letter-spacing: 0.1em; }
        .summary { display: table; width: 100%; margin-bottom: 30px; }
        .summary-cell { display: table-cell; width: 33.33%; padding: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; text-align: center; }
        .summary-title { font-size: 8pt; color: #94a3b8; text-transform: uppercase; font-weight: bold; margin-bottom: 5px; }
        .summary-value { font-size: 16pt; font-weight: bold; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f1f5f9; color: #475569; font-size: 8pt; text-transform: uppercase; text-align: left; padding: 12px 10px; border-bottom: 1px solid #cbd5e1; }
        td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; font-size: 9pt; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 8pt; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
        .category-badge { display: inline-block; padding: 2px 8px; background: #dbeafe; color: #1d4ed8; border-radius: 4px; font-size: 7pt; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAPITULASI EVENT UNIVERSITAS</h1>
        <p>Biro Kemahasiswaan & Alumni &bull; {{ $date }}</p>
    </div>

    <div class="summary">
        <div class="summary-cell">
            <div class="summary-title">Total Kegiatan</div>
            <div class="summary-value">{{ $events->count() }}</div>
        </div>
        <div class="summary-cell" style="border-left: 0;">
            <div class="summary-title">Total Partisipan</div>
            <div class="summary-value">{{ $events->sum('participants_count') }}</div>
        </div>
        <div class="summary-cell" style="border-left: 0;">
            <div class="summary-title">Rata-rata Kehadiran</div>
            <div class="summary-value">{{ $events->count() > 0 ? round($events->sum('participants_count') / $events->count(), 1) : 0 }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Kegiatan</th>
                <th>Kategori</th>
                <th>Penyelenggara</th>
                <th>Tgl Mulai</th>
                <th>Peserta</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $index => $event)
            <tr>
                <td style="width: 5%; text-align: center;">{{ $index + 1 }}</td>
                <td style="width: 35%; font-weight: bold;">{{ $event->title }}</td>
                <td style="width: 15%;"><span class="category-badge">{{ $event->category }}</span></td>
                <td style="width: 20%;">{{ $event->organizer->name }}</td>
                <td style="width: 15%;">{{ \Carbon\Carbon::parse($event->detail->start_date)->format('d/m/Y') }}</td>
                <td style="width: 10%; font-weight: bold; text-align: center;">{{ $event->participants_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis melalui Sistem Informasi Manajemen Event Terintegrasi (SI-MEP) UVERS
    </div>
</body>
</html>

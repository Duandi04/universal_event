<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page {
            margin: 0;
            size: a4 landscape;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            background-image: url('{{ public_path(Storage::url($template->background_path)) }}');
            background-size: cover;
            background-position: center;
        }
        .text-layer {
            position: relative;
            width: 100%;
            height: 100%;
        }
        .name {
            position: absolute;
            top: {{ $layout['name_y'] ?? 100 }}mm;
            left: {{ $layout['name_x'] ?? 0 }}mm;
            width: 100%;
            text-align: center;
            font-size: {{ $layout['name_size'] ?? 36 }}pt;
            font-weight: bold;
            color: {{ $layout['name_color'] ?? '#000000' }};
        }
        .number {
            position: absolute;
            top: {{ $layout['number_y'] ?? 50 }}mm;
            left: {{ $layout['number_x'] ?? 10 }}mm;
            font-size: {{ $layout['number_size'] ?? 10 }}pt;
            color: {{ $layout['number_color'] ?? '#666666' }};
        }
        .qr-code {
            position: absolute;
            bottom: {{ $layout['qr_y'] ?? 20 }}mm;
            right: {{ $layout['qr_x'] ?? 20 }}mm;
        }
        .date {
            position: absolute;
            top: {{ $layout['date_y'] ?? 150 }}mm;
            left: {{ $layout['date_x'] ?? 0 }}mm;
            width: 100%;
            text-align: center;
            font-size: {{ $layout['date_size'] ?? 14 }}pt;
            color: {{ $layout['date_color'] ?? '#000000' }};
        }
        .info {
            position: absolute;
            top: {{ $layout['info_y'] ?? 135 }}mm;
            left: {{ $layout['info_x'] ?? 0 }}mm;
            width: 100%;
            text-align: center;
            font-size: {{ $layout['info_size'] ?? 16 }}pt;
            color: {{ $layout['info_color'] ?? '#333333' }};
        }
    </style>
</head>
<body>
    <div class="text-layer">
        <div class="number">No: {{ $certificate->certificate_number }}</div>
        
        <div class="name">
            {{ strtoupper($user->name) }}
        </div>
        
        <div class="info">
            {{ $layout['info_text'] ?? 'Diberikan Atas Kehadirannya Sebagai Peserta' }}
        </div>

        <div class="date">
            @php
                $formattedDate = \Carbon\Carbon::parse($event->detail->start_date)->translatedFormat('d F Y');
                $dateText = str_replace('[DATE]', $formattedDate, $layout['date_text'] ?? 'Batam, [DATE]');
            @endphp
            {{ $dateText }}
        </div>

        <div class="qr-code">
            <img src="data:image/png;base64,{{ $qrImage }}" style="width: 80px; height: 80px;">
        </div>
    </div>
</body>
</html>

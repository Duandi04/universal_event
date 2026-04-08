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
            @if($template->background_path)
                background-image: url('{{ public_path("storage/" . $template->background_path) }}');
            @endif
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .text-layer {
            position: relative;
            width: 297mm;
            height: 210mm;
        }
        .title {
            position: absolute;
            top: {{ ($layout['title_y'] / 100) * 210 }}mm;
            left: {{ ($layout['title_x'] / 100) * 297 }}mm;
            width: 100%;
            text-align: center;
            font-size: {{ $layout['title_size'] ?? 24 }}pt;
            font-weight: bold;
            color: {{ $layout['title_color'] ?? '#000000' }};
            transform: translate(-50%, -50%);
        }
        .name {
            position: absolute;
            top: {{ ($layout['name_y'] / 100) * 210 }}mm;
            left: {{ ($layout['name_x'] / 100) * 297 }}mm;
            width: 100%;
            text-align: center;
            font-size: {{ $layout['name_size'] ?? 36 }}pt;
            font-weight: bold;
            color: {{ $layout['name_color'] ?? '#000000' }};
            transform: translate(-50%, -50%);
        }
        .prodi {
            position: absolute;
            top: {{ ($layout['prodi_y'] / 100) * 210 }}mm;
            left: {{ ($layout['prodi_x'] / 100) * 297 }}mm;
            width: 100%;
            text-align: center;
            font-size: {{ $layout['prodi_size'] ?? 18 }}pt;
            font-weight: bold;
            color: {{ $layout['prodi_color'] ?? '#64748b' }};
            transform: translate(-50%, -50%);
        }
        .number {
            position: absolute;
            top: {{ ($layout['number_y'] / 100) * 210 }}mm;
            left: {{ ($layout['number_x'] / 100) * 297 }}mm;
            font-size: {{ $layout['number_size'] ?? 10 }}pt;
            color: {{ $layout['number_color'] ?? '#666666' }};
            transform: translate(-50%, -50%);
        }
        .qr-code {
            position: absolute;
            top: {{ ($layout['qr_y'] / 100) * 210 }}mm;
            left: {{ ($layout['qr_x'] / 100) * 297 }}mm;
            transform: translate(-50%, -50%);
        }
        .date {
            position: absolute;
            top: {{ ($layout['date_y'] / 100) * 210 }}mm;
            left: {{ ($layout['date_x'] / 100) * 297 }}mm;
            width: 100%;
            text-align: center;
            font-size: {{ $layout['date_size'] ?? 14 }}pt;
            color: {{ $layout['date_color'] ?? '#000000' }};
            transform: translate(-50%, -50%);
        }
        .info {
            position: absolute;
            top: {{ ($layout['info_y'] / 100) * 210 }}mm;
            left: {{ ($layout['info_x'] / 100) * 297 }}mm;
            width: 80%;
            text-align: center;
            font-size: {{ $layout['info_size'] ?? 16 }}pt;
            color: {{ $layout['info_color'] ?? '#333333' }};
            transform: translate(-50%, -50%);
        }
        .signatory {
            position: absolute;
            top: {{ ($layout['signatory_y'] / 100) * 210 }}mm;
            left: {{ ($layout['signatory_x'] / 100) * 297 }}mm;
            width: 200mm;
            text-align: center;
            font-size: {{ $layout['signatory_size'] ?? 14 }}pt;
            color: {{ $layout['signatory_color'] ?? '#000000' }};
            transform: translate(-50%, -50%);
        }
    </style>
</head>
<body>
    <div class="text-layer">
        <div class="number">No: {{ $certificate->certificate_number }}</div>
        
        <div class="title">
            {{ $event->title }}
        </div>

        <div class="name">
            {{ strtoupper($user->name) }}
        </div>

        @if(isset($layout['prodi_x']))
        <div class="prodi">
            @php
                $userProdi = $user->mahasiswaProfile->programStudi->name ?? '';
            @endphp
            Program Studi {{ $userProdi }}
        </div>
        @endif
        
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

        @if(isset($layout['signatory_name']))
        <div class="signatory">
            <p style="font-weight: bold; margin-bottom: 2mm;">{{ $layout['signatory_name'] }}</p>
            <p style="opacity: 0.8; font-size: 0.9em;">{{ $layout['signatory_title'] }}</p>
        </div>
        @endif

        <div class="qr-code">
            <img src="data:image/png;base64,{{ $qrImage }}" style="width: 80px; height: 80px;">
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat {{ $certNumber }}</title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Helvetica', sans-serif; }
        .certificate-container { 
            width: 100%; height: 100%; 
            position: relative;
            background-color: #f8fafc;
            border: 20px solid #1e40af;
        }
        .content { 
            position: absolute; width: 100%; top: 50%; transform: translateY(-50%);
            text-align: center;
        }
        .title { font-size: 48px; font-weight: bold; color: #1e3a8a; margin-bottom: 10px; }
        .subtitle { font-size: 20px; color: #64748b; margin-bottom: 40px; text-transform: uppercase; letter-spacing: 2px; }
        .name { font-size: 36px; font-weight: bold; color: #111827; text-decoration: underline; margin-bottom: 10px; }
        .nim { font-size: 18px; color: #4b5563; margin-bottom: 30px; }
        .event-name { font-size: 24px; font-weight: 600; color: #1e40af; margin-bottom: 10px; }
        .date { font-size: 16px; color: #6b7280; }
        .qr-code { position: absolute; bottom: 40px; right: 40px; }
        .cert-info { position: absolute; bottom: 40px; left: 40px; text-align: left; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="content">
            <div class="subtitle">Sertifikat Penghargaan</div>
            <div class="title">Diberikan Kepada</div>
            <div class="name">{{ $user->name }}</div>
            <div class="nim">NIM: {{ $user->mahasiswaProfile->nim ?? '-' }}</div>
            <div class="subtitle">Sebagai Peserta dalam Kegiatan</div>
            <div class="event-name">{{ $event->title }}</div>
            <div class="date">Dilaksanakan pada {{ $event->detail->start_date->translatedFormat('d F Y') }}</div>
        </div>

        <div class="cert-info">
            No. Sertifikat: {{ $certNumber }}<br>
            Diterbitkan oleh SI-MEP UVERS<br>
            Validitas dapat dicek melalui QR Code di samping.
        </div>

        <div class="qr-code">
            <img src="data:image/svg+xml;base64,{{ $qrImage }}" width="100">
        </div>
    </div>
</body>
</html>

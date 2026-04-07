@extends('emails.layout')

@section('content')
<div style="text-align: center; margin-bottom: 48px;">
    <div style="width: 80px; height: 80px; background-color: #dcfce7; border-radius: 40px; border: 4px solid #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin: 0 auto 24px; display: flex; align-items: center; justify-content: center; line-height: 80px; font-size: 40px;">
        ✅
    </div>
    <h2 style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0 0 8px;">Pendaftaran Berhasil!</h2>
    <p style="color: #64748b; font-weight: 500; font-size: 16px;">Kami telah mencatat data anda sebagai calon peserta.</p>
</div>

<p>Halo, <strong>{{ $registration->user->name }}</strong>. Terimakasih telah mendaftar untuk mengikuti event kami. Segera lakukan konfirmasi kehadiran atau pembayaran jika diperlukan.</p>

<div class="card">
    <span class="card-title">Event yang Diikuti</span>
    <div class="card-value" style="font-size: 20px; color: #1d4ed8; margin-bottom: 24px;">{{ $registration->event->title }}</div>
    
    <div style="display: grid; grid-template-cols: 1fr 1fr; gap: 24px;">
        <div>
            <span class="card-title">Tanggal Pelaksanaan</span>
            <div class="card-value" style="font-size: 16px;">{{ \Carbon\Carbon::parse($registration->event->detail->start_date)->translatedFormat('d F Y') }}</div>
        </div>
        <div>
            <span class="card-title">Waktu</span>
            <div class="card-value" style="font-size: 16px;">{{ \Carbon\Carbon::parse($registration->event->detail->start_date)->format('H:i') }} WIB</div>
        </div>
    </div>
    
    <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
        <span class="card-title">Lokasi</span>
        <div class="card-value" style="font-size: 16px;">{{ $registration->event->detail->location }}</div>
    </div>
</div>

<div style="text-align: center; margin-top: 48px;">
    <a href="{{ route('public.events.show', $registration->event->slug) }}" class="btn">Lihat Detail Event</a>
    <p style="margin-top: 24px; font-size: 14px; color: #94a3b8; font-weight: 600;">Harap tunjukkan email ini saat melakukan Check-in di lokasi.</p>
</div>
@endsection

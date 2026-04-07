@extends('emails.layout')

@section('content')
<div style="text-align: center; margin-bottom: 48px;">
    <div style="width: 80px; height: 80px; background-color: #fef9c3; border-radius: 40px; border: 4px solid #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin: 0 auto 24px; display: flex; align-items: center; justify-content: center; line-height: 80px; font-size: 40px;">
        ⏰
    </div>
    <h2 style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0 0 8px;">Sampai Jumpa Besok!</h2>
    <p style="color: #64748b; font-weight: 500; font-size: 16px;">Pengingat agenda kegiatan anda di UVERS.</p>
</div>

<p>Halo, <strong>{{ $user->name }}</strong>. Kami ingin mengingatkan bahwa event yang anda ikuti akan dilaksanakan besok. Persiapkan diri anda!</p>

<div class="card">
    <span class="card-title">Event</span>
    <div class="card-value" style="font-size: 20px; color: #2563eb; margin-bottom: 24px;">{{ $event->title }}</div>
    
    <div style="display: grid; grid-template-cols: 1fr 1fr; gap: 24px;">
        <div>
            <span class="card-title">Waktu Mulai</span>
            <div class="card-value" style="font-size: 16px;">{{ \Carbon\Carbon::parse($event->detail->start_date)->translatedFormat('H:i') }} WIB</div>
        </div>
        <div>
            <span class="card-title">Lokasi</span>
            <div class="card-value" style="font-size: 16px;">{{ $event->detail->location }}</div>
        </div>
    </div>
</div>

<div style="text-align: center; margin-top: 48px;">
    <a href="{{ route('public.events.show', $event->slug) }}" class="btn">Lihat Detail & Petunjuk</a>
    <p style="margin-top: 24px; font-size: 14px; color: #94a3b8; font-weight: 600;">Pastikan datang 15 menit sebelum acara dimulai untuk Check-in.</p>
</div>
@endsection

@extends('emails.layout')

@section('content')
<div style="text-align: center; margin-bottom: 48px;">
    <div style="width: 80px; height: 80px; background-color: #dcfce7; border-radius: 40px; border: 4px solid #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin: 0 auto 24px; display: flex; align-items: center; justify-content: center; line-height: 80px; font-size: 40px;">
        🚀
    </div>
    <h2 style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0 0 8px;">Selamat, Event Anda Disetujui!</h2>
    <p style="color: #64748b; font-weight: 500; font-size: 16px;">Kini kegiatan Anda tersedia untuk publik di portal SI-MEP.</p>
</div>

<p>Halo, <strong>{{ $event->organizer->name }}</strong>. Kami menginformasikan bahwa event Anda yang berjudul <strong>{{ $event->title }}</strong> telah berhasil diverifikasi dan disetujui oleh tim administrasi.</p>

<div class="card">
    <span class="card-title">Event</span>
    <div class="card-value" style="font-size: 18px; color: #1e293b;">{{ $event->title }}</div>
    
    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
        <span class="card-title">Kategori & Tingkat</span>
        <div class="card-value" style="font-size: 14px; color: #64748b;">{{ $event->category }} &bull; {{ $event->level }}</div>
    </div>

    @if($notes)
    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
        <span class="card-title">Catatan Reviewer</span>
        <div class="card-value" style="font-size: 14px; color: #0f172a; font-style: italic;">"{{ $notes }}"</div>
    </div>
    @endif
</div>

<div style="text-align: center; margin-top: 48px;">
    <a href="{{ route('public.events.show', $event->slug) }}" class="btn">Kunjungi Halaman Event</a>
    <p style="margin-top: 24px; font-size: 14px; color: #94a3b8;">Event Anda kini sudah dapat dicari dan didaftarkan oleh mahasiswa.</p>
</div>
@endsection

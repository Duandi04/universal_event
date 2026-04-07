@extends('emails.layout')

@section('content')
<div style="text-align: center; margin-bottom: 48px;">
    <div style="width: 80px; height: 80px; background-color: #fee2e2; border-radius: 40px; border: 4px solid #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin: 0 auto 24px; display: flex; align-items: center; justify-content: center; line-height: 80px; font-size: 40px;">
        ⚠️
    </div>
    <h2 style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0 0 8px;">Update Status Event</h2>
    <p style="color: #64748b; font-weight: 500; font-size: 16px;">Kami membutuhkan informasi tambahan atau revisi pada kegiatan anda.</p>
</div>

<p>Halo, <strong>{{ $event->organizer->name }}</strong>. Terimakasih telah mengajukan event <strong>{{ $event->title }}</strong>. Tim reviewer kami telah meninjau pengajuan anda dan memberitahu beberapa catatan koreksi sebagai berikut:</p>

<div class="card" style="background-color: #fff7ed; border-color: #ffedd5;">
    <span class="card-title" style="color: #ea580c;">Catatan Revisi</span>
    <div class="card-value" style="font-size: 16px; color: #9a3412; font-style: italic;">
        @if($notes)
            "{{ $notes }}"
        @else
            "Harap perbaiki detail deskripsi atau lampiran yang kurang lengkap."
        @endif
    </div>
</div>

<p style="font-size: 14px; color: #64748b;">Silakan login ke dashboard SI-MEP untuk melakukan pembaruan pada data event anda dan ajukan kembali untuk review ulang.</p>

<div style="text-align: center; margin-top: 48px;">
    <a href="{{ route('events.edit', $event->id) }}" class="btn" style="background-color: #f97316; box-shadow: 0 10px 15px -3px rgba(249, 115, 22, 0.3);">Edit Event Sekarang</a>
</div>
@endsection

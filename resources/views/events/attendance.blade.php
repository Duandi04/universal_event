<x-app-layout>
    <x-slot name="header">
        Presensi Peserta: {{ $event->title }}
    </x-slot>

    <div class="row mb-4 align-items-center">
        <div class="col-8">
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary border-0 fw-bold">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
        <div class="col-4 text-end">
            <div class="badge bg-primary px-3 py-2 fs-6 shadow-sm">
                {{ $registrations->whereNotNull('attendance')->count() }} / {{ $registrations->count() }} Hadir
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom py-3">
             <h5 class="mb-0 fw-bold">Daftar Konfirmasi Pendaftaran</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Pendaftaran</th>
                        <th>Nama Peserta</th>
                        <th>Status Hadir</th>
                        <th class="pe-4 text-end">Tandai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $reg)
                    <tr>
                        <td class="ps-4 fw-bold text-secondary small">{{ $reg->registration_number }}</td>
                        <td>
                            <div class="fw-bold">{{ $reg->user->name }}</div>
                            <small class="text-muted">{{ $reg->user->email }}</small>
                        </td>
                        <td>
                            @if($reg->attendance)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i> Hadir
                                </span>
                                <div class="small text-muted mt-1" style="font-size: 0.7rem;">
                                    {{ $reg->attendance->check_in_at->format('H:i, d M Y') }}
                                </div>
                            @else
                                <span class="badge bg-light text-muted border px-3 py-2">
                                    Belum Hadir
                                </span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            @if(!$reg->attendance)
                            <form action="{{ route('events.attendance.mark', [$event->id, $reg->user->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">
                                    <i class="bi bi-check2 me-1"></i> Hadir
                                </button>
                            </form>
                            @else
                            <form action="{{ route('events.attendance.unmark', [$event->id, $reg->user->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm px-3 shadow-sm" onclick="return confirm('Batalkan absensi?')">
                                    <i class="bi bi-x-lg me-1"></i> Batal
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-5 text-center text-muted">
                             Belum ada pendaftar yang terkonfirmasi untuk event ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

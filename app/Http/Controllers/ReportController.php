<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display report dashboard with filters.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Event::class); // Only Admin/Super Admin via middleware in routes

        $query = Event::withCount(['registrations as participants_count' => function($q) {
            $q->where('status', 'CONFIRMED');
        }]);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereHas('detail', function($q) use ($request) {
                $q->whereBetween('start_date', [$request->start_date, $request->end_date]);
            });
        }

        $events = $query->latest()->get();
        
        $totalParticipants = $events->sum('participants_count');
        $totalEvents = $events->count();
        $avgParticipation = $totalEvents > 0 ? round($totalParticipants / $totalEvents, 1) : 0;

        $categories = ['Seminar', 'Workshop', 'Competition', 'Talkshow', 'Concert', 'Other'];

        return view('reports.index', compact('events', 'totalParticipants', 'totalEvents', 'avgParticipation', 'categories'));
    }

    /**
     * Export the filtered data to PDF.
     */
    public function export(Request $request)
    {
        $this->authorize('viewAny', Event::class);

        $query = Event::with(['detail', 'organizer'])->withCount(['registrations as participants_count' => function($q) {
            $q->where('status', 'CONFIRMED');
        }]);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->get();

        $data = [
            'events' => $events,
            'title' => 'Laporan Rekapitulasi Event UVERS',
            'date' => now()->translatedFormat('d F Y'),
            'filters' => $request->all()
        ];

        $pdf = Pdf::loadView('reports.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Event_' . date('Ymd_His') . '.pdf');
    }
}

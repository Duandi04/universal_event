<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Match role name case-insensitive or exact as defined in Spatie
        if ($user->hasAnyRole(['super-admin', 'admin-kemahasiswaan'])) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('kaprodi')) {
            return $this->kaprodiDashboard();
        } elseif ($user->hasRole('dosen')) {
            return $this->dosenDashboard();
        } else {
            return $this->pesertaDashboard();
        }
    }

    private function adminDashboard()
    {
        $stats = [
            'total_events' => Event::count(),
            'pending_approval' => Event::where('status', 'SUBMITTED')->count(),
            'total_participants' => User::role('peserta')->count(),
            'published_events' => Event::where('status', 'PUBLISHED')->count(),
            'event_by_category' => Event::select('category', DB::raw('count(*) as count'))
                ->groupBy('category')->get(),
            'total_registrations' => EventRegistration::where('status', 'CONFIRMED')->count(),
        ];
        
        $recentEvents = Event::with('organizer')->latest()->limit(5)->get();
        $recentRegistrations = EventRegistration::with(['user', 'event'])->latest()->limit(5)->get();
        
        return view('dashboard.admin', compact('stats', 'recentEvents', 'recentRegistrations'));
    }

    private function dosenDashboard()
    {
        $user = Auth::user();
        $myEvents = Event::where('organizer_id', $user->id)->latest()->get();
        
        $stats = [
            'my_total' => $myEvents->count(),
            'approved' => $myEvents->whereIn('status', ['APPROVED', 'PUBLISHED'])->count(),
            'pending' => $myEvents->where('status', 'SUBMITTED')->count(),
        ];

        return view('dashboard.dosen', compact('stats', 'myEvents'));
    }

    private function pesertaDashboard()
    {
        $user = Auth::user();
        $now = now();
        
        $myRegistrations = EventRegistration::where('user_id', $user->id)
            ->with(['event.detail'])
            ->latest()
            ->get();

        $activeEvents = $myRegistrations->filter(function($reg) use ($now) {
            return $reg->event->detail->start_date >= $now;
        });

        $pastEvents = $myRegistrations->filter(function($reg) use ($now) {
            return $reg->event->detail->start_date < $now;
        });
        
        return view('dashboard.peserta', compact('activeEvents', 'pastEvents'));
    }

    private function kaprodiDashboard()
    {
        // Kaprodi might see events from their prodi only
        // For MVP, reuse admin dashboard
        return $this->adminDashboard();
    }
}

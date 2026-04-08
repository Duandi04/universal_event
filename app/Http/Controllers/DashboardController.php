<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Models\Room;
use App\Models\Certificate;
use App\Models\AuditLog;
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
        $totalEvents = Event::count();
        $eventsNeedApproval = Event::where('status', 'SUBMITTED')->count();
        $totalUsers = User::role('peserta')->count();
        $totalRooms = Room::count();
        $publishedEvents = Event::where('status', 'PUBLISHED')->count();
        $totalRegistrations = EventRegistration::where('status', 'CONFIRMED')->count();
        
        $stats = [
            'total_events' => $totalEvents,
            'pending_approval' => $eventsNeedApproval,
            'total_participants' => $totalUsers,
            'published_events' => $publishedEvents,
            'event_by_category' => Event::select('category', DB::raw('count(*) as count'))
                ->groupBy('category')->get(),
            'total_registrations' => $totalRegistrations,
        ];
        
        $recentEvents = Event::with('organizer')->latest()->limit(5)->get();
        $recentRegistrations = EventRegistration::with(['user', 'event'])->latest()->limit(5)->get();
        $auditLogs = AuditLog::with('user')->latest()->limit(5)->get();
        
        return view('dashboard.admin', compact(
            'stats', 
            'totalEvents', 
            'eventsNeedApproval', 
            'totalUsers', 
            'totalRooms',
            'recentEvents', 
            'recentRegistrations',
            'auditLogs'
        ));
    }

    private function dosenDashboard()
    {
        $user = Auth::user();
        $myEvents = Event::where('organizer_id', $user->id)->latest()->get();
        
        $totalMyEvents = $myEvents->count();
        $activeEvents = $myEvents->whereIn('status', ['APPROVED', 'PUBLISHED'])->count();
        $totalParticipants = EventRegistration::whereIn('event_id', $myEvents->pluck('id'))
            ->where('status', 'CONFIRMED')
            ->count();
        $myRecentEvents = $myEvents->take(5);

        $stats = [
            'my_total' => $totalMyEvents,
            'approved' => $myEvents->whereIn('status', ['APPROVED', 'PUBLISHED'])->count(),
            'pending' => $myEvents->where('status', 'SUBMITTED')->count(),
        ];

        return view('dashboard.dosen', compact('stats', 'totalMyEvents', 'activeEvents', 'totalParticipants', 'myRecentEvents'));
    }

    private function pesertaDashboard()
    {
        $user = Auth::user();
        $now = now();
        
        $myRegistrations = EventRegistration::where('user_id', $user->id)
            ->with(['event.detail'])
            ->latest()
            ->get();

        $registeredEvents = $myRegistrations->count();
        $myCertificates = Certificate::where('user_id', $user->id)->with('event')->latest()->get();

        $activeEvents = $myRegistrations->filter(function($reg) use ($now) {
            return $reg->event->detail && $reg->event->detail->start_date >= $now;
        });

        $pastEvents = $myRegistrations->filter(function($reg) use ($now) {
            return $reg->event->detail && $reg->event->detail->start_date < $now;
        });
        
        return view('dashboard.peserta', compact('myRegistrations', 'registeredEvents', 'myCertificates', 'activeEvents', 'pastEvents'));
    }

    private function kaprodiDashboard()
    {
        // Kaprodi might see events from their prodi only
        // For MVP, reuse admin dashboard
        return $this->adminDashboard();
    }
}

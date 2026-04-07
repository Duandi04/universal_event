<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display the attendance list for a specific event.
     */
    public function index(Event $event)
    {
        $this->authorize('view', $event);

        $registrations = EventRegistration::where('event_id', $event->id)
            ->where('status', 'CONFIRMED')
            ->with(['user', 'attendance'])
            ->get();

        return view('events.attendance', compact('event', 'registrations'));
    }

    /**
     * Mark a user as attended (check-in).
     */
    public function mark(Request $request, Event $event, User $user)
    {
        // Only admins, kaprodi, or organized can mark attendance
        if (!Auth::user()->hasAnyRole(['super-admin', 'admin-kemahasiswaan', 'kaprodi']) && Auth::id() !== $event->organizer_id) {
            abort(403);
        }

        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        $attendance = EventAttendance::firstOrCreate(
            ['event_id' => $event->id, 'user_id' => $user->id],
            [
                'registration_id' => $registration ? $registration->id : null,
                'check_in_at' => now(),
                'verified_by' => Auth::id(),
                'verification_method' => 'Manual'
            ]
        );

        return back()->with('success', 'Kehadiran ' . $user->name . ' berhasil dicatat.');
    }

    /**
     * Remove attendance record.
     */
    public function unmark(Event $event, User $user)
    {
        if (!Auth::user()->hasAnyRole(['super-admin', 'admin-kemahasiswaan', 'kaprodi']) && Auth::id() !== $event->organizer_id) {
            abort(403);
        }

        EventAttendance::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->delete();

        return back()->with('info', 'Catatan kehadiran berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use App\Services\EligibilityCheckerService;

class RegistrationController extends Controller
{
    protected $eligibilityService;
    protected $notifier;

    public function __construct(EligibilityCheckerService $eligibilityService, \App\Services\NotificationDispatcherService $notifier)
    {
        $this->eligibilityService = $eligibilityService;
        $this->notifier = $notifier;
    }

    public function register(Request $request, Event $event)
    {
        $this->authorize('register', [EventRegistration::class, $event]);

        $user = auth()->user();

        // 1. Eligibility Check
        $check = $this->eligibilityService->check($user, $event);
        if (!$check['eligible']) {
            return back()->with('error', $check['message']);
        }

        // 2. Quota Check
        $currentRegistrations = EventRegistration::where('event_id', $event->id)
            ->whereIn('status', ['PENDING', 'CONFIRMED'])
            ->count();
            
        if ($event->detail && $event->detail->quota > 0 && $currentRegistrations >= $event->detail->quota) {
            return back()->with('error', 'Mohon maaf, kuota peserta sudah penuh.');
        }

        // 3. Conflict Check (Overlap)
        if ($event->detail) {
            $conflict = EventRegistration::where('user_id', $user->id)
                ->whereIn('status', ['PENDING', 'CONFIRMED'])
                ->whereHas('event.detail', function($q) use ($event) {
                    $q->where(function($query) use ($event) {
                        $query->whereBetween('start_date', [$event->detail->start_date, $event->detail->end_date])
                              ->orWhereBetween('end_date', [$event->detail->start_date, $event->detail->end_date])
                              ->orWhere(function($sub) use ($event) {
                                  $sub->where('start_date', '<=', $event->detail->start_date)
                                      ->where('end_date', '>=', $event->detail->end_date);
                              });
                    });
                })->first();

            if ($conflict) {
                // We'll proceed but give a warning if the user confirms? 
                // Or just show a warning message in the session for the next view.
                session()->flash('warning', 'Hati-hati: Anda sudah terdaftar di event "' . $conflict->event->title . '" yang diadakan pada waktu yang bersamaan.');
            }
        }

        // 3. Register
        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'registration_date' => now(),
            'status' => $event->detail && $event->detail->cost > 0 ? 'PENDING' : 'CONFIRMED',
            // if paid, they need to pay. If free, auto confirmed.
        ]);

        // 4. Notify via dispatcher
        $this->notifier->notifyRegistrationConfirmed($registration);

        return back()->with('success', 'Pendaftaran berhasil!');
    }

    public function cancel(Request $request, EventRegistration $registration)
    {
        $this->authorize('cancel', $registration);

        $registration->update(['status' => 'CANCELLED']);

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }

    public function checkIn(Request $request, EventRegistration $registration)
    {
        // Add attendance logic
        $registration->attendance()->create([
            'check_in_time' => now(),
            'method' => 'QR_SCAN',
        ]);

        return response()->json(['success' => true, 'message' => 'Check-in berhasil.']);
    }

    public function export(Event $event)
    {
        // To be implemented using Laravel Excel in Phase 4
    }
}

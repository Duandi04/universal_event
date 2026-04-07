<?php

namespace App\Policies;

use App\Models\EventRegistration;
use App\Models\User;
use App\Models\Event;
use Carbon\Carbon;

class RegistrationPolicy
{
    /**
     * Determine whether the user can register for the given event.
     */
    public function register(User $user, Event $event): bool
    {
        if ($event->status !== 'PUBLISHED') {
            return false;
        }

        if ($event->detail && $event->detail->registration_deadline) {
            if (Carbon::now()->isAfter($event->detail->registration_deadline)) {
                return false;
            }
        }

        // Additional eligibility logic goes into the EligibilityCheckerService
        return true;
    }

    /**
     * Determine whether the user can cancel their registration.
     */
    public function cancel(User $user, EventRegistration $registration): bool
    {
        if ($user->id !== $registration->user_id) {
            return false;
        }

        if ($registration->status !== 'PENDING' && $registration->status !== 'CONFIRMED') {
            return false;
        }

        // Ideally can check deadline to cancel
        $event = $registration->event;
        if ($event && $event->detail && $event->detail->registration_deadline) {
             if (Carbon::now()->isAfter($event->detail->registration_deadline)) {
                 return false;
             }
        }

        return true;
    }
}

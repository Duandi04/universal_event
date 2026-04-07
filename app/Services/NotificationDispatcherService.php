<?php

namespace App\Services;

use App\Jobs\SendEmailJob;
use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Mail\EventApprovedMail;
use App\Mail\EventRejectedMail;
use App\Mail\RegistrationConfirmedMail;
use Illuminate\Support\Facades\Log;

class NotificationDispatcherService
{
    /**
     * Dispatch notification to organizer when event is approved.
     */
    public function notifyEventApproved(Event $event, ?string $notes = null)
    {
        $organizer = $event->organizer;
        if ($organizer && $organizer->email) {
            SendEmailJob::dispatch($organizer->email, new EventApprovedMail($event, $notes));
        }
    }

    /**
     * Dispatch notification to organizer when event is rejected/needs revision.
     */
    public function notifyEventRejected(Event $event, ?string $notes = null)
    {
        $organizer = $event->organizer;
        if ($organizer && $organizer->email) {
            SendEmailJob::dispatch($organizer->email, new EventRejectedMail($event, $notes));
        }
    }

    /**
     * Dispatch confirmation to participant when registration is successful.
     */
    public function notifyRegistrationConfirmed(EventRegistration $registration)
    {
        $user = $registration->user;
        if ($user && $user->email) {
            SendEmailJob::dispatch($user->email, new RegistrationConfirmedMail($registration));
        }
    }

    /**
     * Bulk notify participants (e.g. for reminders).
     */
    public function notifyBulk($users, $mailable)
    {
        foreach ($users as $user) {
            if ($user->email) {
                SendEmailJob::dispatch($user->email, $mailable);
            }
        }
    }
}

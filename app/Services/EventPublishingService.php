<?php

namespace App\Services;

use App\Models\Event;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationDispatcherService;

class EventPublishingService
{
    protected $notifier;

    public function __construct(NotificationDispatcherService $notifier)
    {
        $this->notifier = $notifier;
    }

    /**
     * Submit an event for approval.
     */
    public function submit(Event $event, $user)
    {
        return DB::transaction(function () use ($event, $user) {
            $event->status = 'SUBMITTED';
            $event->save();

            $this->logAction($event, $user, 'SUBMIT', 'Submitted event for review.');

            // Future: Notify Kaprodi/Admin about new submission
            return $event;
        });
    }

    /**
     * Approve an event.
     */
    public function approve(Event $event, $user, ?string $notes = null)
    {
        return DB::transaction(function () use ($event, $user, $notes) {
            $event->status = 'APPROVED';
            $event->save();

            $this->logAction($event, $user, 'APPROVE', $notes ?? 'Event approved.');
            
            $this->publish($event, $user);

            // Notify organizer via dispatcher
            $this->notifier->notifyEventApproved($event, $notes);

            return $event;
        });
    }

    /**
     * Reject an event.
     */
    public function reject(Event $event, $user, ?string $notes = null)
    {
        if (in_array($event->status, ['APPROVED', 'PUBLISHED', 'COMPLETED'])) {
            throw new \Exception('Event yang sudah disetujui atau dipublikasikan tidak dapat ditolak.');
        }

        return DB::transaction(function () use ($event, $user, $notes) {
            $event->status = 'REJECTED';
            $event->save();

            $this->logAction($event, $user, 'REJECT', $notes ?? 'Event rejected.');

            $this->notifier->notifyEventRejected($event, $notes);

            return $event;
        });
    }

    /**
     * Request revision for an event.
     */
    public function requestRevision(Event $event, $user, ?string $notes = null)
    {
        if (in_array($event->status, ['APPROVED', 'PUBLISHED', 'COMPLETED'])) {
            throw new \Exception('Event yang sudah disetujui atau dipublikasikan tidak dapat diminta revisi.');
        }

        return DB::transaction(function () use ($event, $user, $notes) {
            $event->status = 'DRAFT'; // Sends it back to draft
            $event->save();

            $this->logAction($event, $user, 'REQUEST_REVISION', $notes ?? 'Revision requested.');

            $this->notifier->notifyEventRejected($event, $notes);

            return $event;
        });
    }
    
    /**
     * Publish an event manually or automatically after approval.
     */
    public function publish(Event $event, $user)
    {
        if ($event->status !== 'APPROVED') {
            return false;
        }

        return DB::transaction(function () use ($event, $user) {
            $event->status = 'PUBLISHED';
            $event->save();

            $this->logAction($event, $user, 'PUBLISH', 'Event published to public portal.');

            return $event;
        });
    }

    /**
     * Log the action to AuditLog.
     */
    private function logAction(Event $event, $user, string $action, string $changes)
    {
        AuditLog::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'action' => $action,
            'notes' => $changes,
            'ip_address' => request()->ip(),
        ]);
    }
}

<?php

namespace App\Jobs;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Mail\EventReminderMail;
use App\Services\NotificationDispatcherService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class EventReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     * This job iterates through events starting in 24 hours and sends reminders.
     */
    public function handle(NotificationDispatcherService $notifier): void
    {
        $tomorrowStart = Carbon::tomorrow();
        $tomorrowEnd = Carbon::tomorrow()->endOfDay();

        $events = Event::whereHas('detail', function ($query) use ($tomorrowStart, $tomorrowEnd) {
            $query->whereBetween('start_date', [$tomorrowStart, $tomorrowEnd]);
        })->where('status', 'PUBLISHED')->get();

        foreach ($events as $event) {
            $registrations = EventRegistration::with('user')
                ->where('event_id', $event->id)
                ->where('status', 'CONFIRMED')
                ->get();

            foreach ($registrations as $reg) {
                if ($reg->user && $reg->user->email) {
                    $notifier->notifyBulk([$reg->user], new EventReminderMail($event, $reg->user));
                }
            }
        }
    }
}

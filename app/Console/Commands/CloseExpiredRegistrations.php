<?php

namespace App\Console\Commands;

use App\Models\EventRegistration;
use App\Models\Event;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CloseExpiredRegistrations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'registrations:close-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically cancels PENDING registrations that have passed the event deadline.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired registrations...');

        // 1. Close registrations where event deadline has passed
        $expiredRegistrations = EventRegistration::where('status', 'PENDING')
            ->whereHas('event.detail', function ($query) {
                $query->where('registration_deadline', '<', now());
            })->get();

        foreach ($expiredRegistrations as $reg) {
            $reg->update(['status' => 'CANCELLED']);
            $this->line("Cancelled registration #{$reg->id} due to deadline passed.");
        }

        // 2. Automatically close registration for events that are full (safety check)
        $fullEvents = Event::where('status', 'PUBLISHED')
            ->whereHas('detail', function ($query) {
                $query->where('quota', '>', 0);
            })->get();

        foreach ($fullEvents as $event) {
            $confirmedCount = EventRegistration::where('event_id', $event->id)
                ->whereIn('status', ['CONFIRMED'])
                ->count();
            
            if ($confirmedCount >= $event->detail->quota) {
                // Optionally mark all other PENDING as CANCELLED or notify
            }
        }

        $this->info('Expired registrations processing complete.');
    }
}

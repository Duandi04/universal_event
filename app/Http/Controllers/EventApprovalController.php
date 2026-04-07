<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Services\EventPublishingService;

class EventApprovalController extends Controller
{
    protected $service;

    public function __construct(EventPublishingService $service)
    {
        $this->service = $service;
    }

    public function show(Event $event)
    {
        $this->authorize('approve', $event);

        $event->load(['detail', 'targets', 'organizer']);
        
        $history = \App\Models\AuditLog::where('event_id', $event->id)
            ->latest()
            ->paginate(5);

        return view('events.approval.show', compact('event', 'history'));
    }

    public function submit(Request $request, Event $event)
    {
        $this->authorize('update', $event); // Only organizer can submit

        $this->service->submit($event, auth()->user());

        return back()->with('success', 'Event berhasil diajukan untuk review.');
    }

    public function approve(Request $request, Event $event)
    {
        $this->authorize('approve', $event);

        $request->validate([
            'notes' => 'nullable|string'
        ]);

        try {
            $this->service->approve($event, auth()->user(), $request->notes);
            return back()->with('success', 'Event berhasil disetujui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Event $event)
    {
        $this->authorize('approve', $event);

        $request->validate([
            'notes' => 'required|string'
        ]);

        try {
            $this->service->reject($event, auth()->user(), $request->notes);
            return back()->with('error', 'Event ditolak.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function requestRevision(Request $request, Event $event)
    {
        $this->authorize('approve', $event);

        $request->validate([
            'notes' => 'required|string'
        ]);

        try {
            $this->service->requestRevision($event, auth()->user(), $request->notes);
            return back()->with('info', 'Permintaan revisi berhasil dikirim.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

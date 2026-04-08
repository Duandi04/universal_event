<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDetail;
use App\Models\EventTarget;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EventController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Event::class);

        $query = Event::with(['detail', 'organizer']);

        // If not super admin/admin kemahasiswaan, only show own events
        if (!auth()->user()->hasAnyRole(['super-admin', 'admin-kemahasiswaan'])) {
            $query->where('organizer_id', auth()->id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->latest()->paginate(10);

        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Event::class);

        $fakultas = Fakultas::all();
        $prodi = ProgramStudi::all();
        $categories = ['Seminar', 'Workshop', 'Competition', 'Talkshow', 'Concert', 'Other'];
        $levels = ['Internal', 'Regional', 'National', 'International'];
        $rooms = Room::all();

        return view('events.create', compact('fakultas', 'prodi', 'categories', 'levels', 'rooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Event::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'level' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'room_id' => 'required|exists:rooms,id',
            'location' => 'nullable|string',
            'cost' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:0',
            'registration_deadline' => 'required|date|before:start_date',
            'thumbnail' => 'nullable|image|max:2048',
            'targets' => 'nullable|array',
            'targets.*.type' => 'required|string|in:Fakultas,Prodi',
            'targets.*.id' => 'required|integer',
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $event = Event::create([
                'organizer_id' => auth()->id(),
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . rand(1000, 9999),
                'description' => $validated['description'],
                'category' => $validated['category'],
                'level' => $validated['level'],
                'status' => 'DRAFT',
            ]);

            if ($request->hasFile('thumbnail')) {
                $event->thumbnail = $request->file('thumbnail')->store('events/thumbnails', 'public');
                $event->save();
            }

            EventDetail::create([
                'event_id' => $event->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'room_id' => $validated['room_id'],
                'location' => $validated['location'] ?? 'Universitas Universal',
                'cost' => $validated['cost'],
                'quota' => $validated['quota'],
                'registration_deadline' => $validated['registration_deadline'],
            ]);

            if (isset($validated['targets'])) {
                foreach ($validated['targets'] as $target) {
                    EventTarget::create([
                        'event_id' => $event->id,
                        'targetable_type' => $target['type'] === 'Fakultas' ? Fakultas::class : ProgramStudi::class,
                        'targetable_id' => $target['id'],
                    ]);
                }
            }

            return redirect()->route('events.index')->with('success', 'Event berhasil dibuat sebagai Draft.');
        });
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        $event->load(['detail', 'targets']);
        $fakultas = Fakultas::all();
        $prodi = ProgramStudi::all();
        $categories = ['Seminar', 'Workshop', 'Competition', 'Talkshow', 'Concert', 'Other'];
        $levels = ['Internal', 'Regional', 'National', 'International'];
        $rooms = Room::all();

        return view('events.edit', compact('event', 'fakultas', 'prodi', 'categories', 'levels', 'rooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'level' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'room_id' => 'required|exists:rooms,id',
            'location' => 'nullable|string',
            'cost' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:0',
            'registration_deadline' => 'required|date|before:start_date',
            'thumbnail' => 'nullable|image|max:2048',
            'targets' => 'nullable|array',
            'targets.*.type' => 'required|string|in:Fakultas,Prodi',
            'targets.*.id' => 'required|integer',
        ]);

        return DB::transaction(function () use ($request, $validated, $event) {
            $event->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category' => $validated['category'],
                'level' => $validated['level'],
            ]);

            if ($request->hasFile('thumbnail')) {
                if ($event->thumbnail) {
                    Storage::disk('public')->delete($event->thumbnail);
                }
                $event->thumbnail = $request->file('thumbnail')->store('events/thumbnails', 'public');
                $event->save();
            }

            $event->detail->update([
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'room_id' => $validated['room_id'],
                'location' => $validated['location'] ?? 'Universitas Universal',
                'cost' => $validated['cost'],
                'quota' => $validated['quota'],
                'registration_deadline' => $validated['registration_deadline'],
            ]);

            // Sync targets
            $event->targets()->delete();
            if (isset($validated['targets'])) {
                foreach ($validated['targets'] as $target) {
                    EventTarget::create([
                        'event_id' => $event->id,
                        'targetable_type' => $target['type'] === 'Fakultas' ? Fakultas::class : ProgramStudi::class,
                        'targetable_id' => $target['id'],
                    ]);
                }
            }

            return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui.');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        if ($event->thumbnail) {
            Storage::disk('public')->delete($event->thumbnail);
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus.');
    }

    /**
     * Duplicate an existing event.
     */
    public function duplicate(Event $event)
    {
        $this->authorize('create', Event::class);

        $newEvent = $event->replicate();
        $newEvent->title = $newEvent->title . ' (Copy)';
        $newEvent->slug = Str::slug($newEvent->title) . '-' . rand(1000, 9999);
        $newEvent->status = 'DRAFT';
        $newEvent->save();

        if ($event->detail) {
            $newDetail = $event->detail->replicate();
            $newDetail->event_id = $newEvent->id;
            $newDetail->save();
        }

        foreach ($event->targets as $target) {
            $newTarget = $target->replicate();
            $newTarget->event_id = $newEvent->id;
            $newTarget->save();
        }

        return redirect()->route('events.index')->with('success', 'Event berhasil diduplikasi sebagai Draft.');
    }
}

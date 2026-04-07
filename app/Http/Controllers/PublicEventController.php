<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PublicEventController extends Controller
{
    /**
     * Display a listing of public events.
     */
    public function index(Request $request)
    {
        $query = Event::with(['detail', 'targets'])
                      ->where('status', 'PUBLISHED');

        // Text search
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Fetch paginated
        $events = $query->latest()->paginate(9);

        // Fetch categories for filter dropdown
        $categories = Event::where('status', 'PUBLISHED')->distinct()->pluck('category');

        return view('public.events.index', compact('events', 'categories'));
    }

    /**
     * Display a specific event.
     */
    public function show(string $slug)
    {
        $event = Event::with(['detail', 'targets', 'organizer.adminProfile', 'organizer.dosenProfile', 'organizer.mahasiswaProfile'])
                      ->where('slug', $slug)
                      ->whereIn('status', ['PUBLISHED', 'COMPLETED'])
                      ->firstOrFail();

        // Calculate countdown
        $start_date = Carbon::parse($event->detail->start_date);
        
        return view('public.events.show', compact('event', 'start_date'));
    }
}

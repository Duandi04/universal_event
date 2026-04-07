<?php

namespace App\Repositories;

use App\Interfaces\EventRepositoryInterface;
use App\Models\Event;

class EventRepository implements EventRepositoryInterface
{
    public function getAllPublished()
    {
        return Event::published()->with(['detail', 'organizer'])->get();
    }

    public function findBySlug($slug)
    {
        return Event::where('slug', $slug)->with(['detail', 'organizer', 'targets'])->firstOrFail();
    }

    public function create(array $data)
    {
        return Event::create($data);
    }

    public function update($id, array $data)
    {
        $event = Event::findOrFail($id);
        $event->update($data);
        return $event;
    }

    public function delete($id)
    {
        return Event::destroy($id);
    }

    public function getPendingApproval()
    {
        return Event::whereIn('status', ['SUBMITTED', 'UNDER_REVIEW'])->with('organizer')->get();
    }
}

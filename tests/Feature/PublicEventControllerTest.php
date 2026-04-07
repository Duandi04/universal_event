<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class PublicEventControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public event listing.
     */
    public function test_can_view_event_listing_page(): void
    {
        // Create an event with detail
        $event = Event::factory()->create(['status' => 'PUBLISHED']);
        EventDetail::create([
            'event_id' => $event->id,
            'start_date' => Carbon::now()->addDays(5),
            'end_date' => Carbon::now()->addDays(5)->addHours(2),
            'registration_deadline' => Carbon::now()->addDays(2),
            'location' => 'Digital Hall',
            'quota' => 100,
            'cost' => 0,
        ]);

        $response = $this->get(route('public.events.index'));

        $response.assertStatus(200);
        $response.assertSee($event->title);
        $response.assertSee($event->category);
    }

    /**
     * Test event search by title.
     */
    public function test_can_search_events_by_title(): void
    {
        $specific_event = Event::factory()->create(['title' => 'Unique Seminar Title', 'status' => 'PUBLISHED']);
        $other_event = Event::factory()->create(['title' => 'Common Title', 'status' => 'PUBLISHED']);
        
        // Add details
        EventDetail::create(['event_id' => $specific_event->id, 'start_date' => now(), 'end_date' => now(), 'registration_deadline' => now(), 'location' => 'L1', 'quota' => 1, 'cost' => 0]);
        EventDetail::create(['event_id' => $other_event->id, 'start_date' => now(), 'end_date' => now(), 'registration_deadline' => now(), 'location' => 'L2', 'quota' => 1, 'cost' => 0]);

        $response = $this->get(route('public.events.index', ['q' => 'Unique']));

        $response.assertStatus(200);
        $response.assertSee('Unique Seminar Title');
        $response.assertDontSee('Common Title');
    }

    /**
     * Test single event view.
     */
    public function test_can_view_specific_event_details(): void
    {
        $event = Event::factory()->create(['status' => 'PUBLISHED']);
        EventDetail::create([
            'event_id' => $event->id,
            'start_date' => Carbon::now()->addDays(10),
            'end_date' => Carbon::now()->addDays(10)->addHours(2),
            'registration_deadline' => Carbon::now()->addDays(5),
            'location' => 'Lab Komputer',
            'quota' => 50,
            'cost' => 50000,
            'speakers' => json_encode([['name' => 'John Doe', 'title' => 'Expert']])
        ]);

        $response = $this->get(route('public.events.show', $event->slug));

        $response.assertStatus(200);
        $response.assertSee($event->title);
        $response.assertSee('John Doe');
        $response.assertSee('50.000');
    }

    /**
     * Test that draft events are not visible publicly.
     */
    public function test_draft_events_are_not_visible_publicly(): void
    {
        $event = Event::factory()->create(['status' => 'DRAFT']);

        $response = $this->get(route('public.events.show', $event->slug));

        $response.assertStatus(404);
    }
}

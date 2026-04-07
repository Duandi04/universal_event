<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class EventDetail extends Model
{
    protected $fillable = [
        'event_id', 'start_date', 'end_date', 'location', 'room_id',
        'speakers', 'cost', 'quota', 'registration_deadline'
    ];

    protected $casts = [
        'speakers' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'registration_deadline' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}

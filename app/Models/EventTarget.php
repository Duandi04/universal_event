<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class EventTarget extends Model
{
    protected $fillable = ['event_id', 'targetable_type', 'targetable_id', 'extra'];

    protected $casts = [
        'extra' => 'array'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function targetable()
    {
        return $this->morphTo();
    }
}

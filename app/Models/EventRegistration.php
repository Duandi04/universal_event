<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;
use App\Models\User;

class EventRegistration extends Model
{
    protected $fillable = [
        'event_id', 'user_id', 'registration_number', 
        'status', 'total_amount', 'payment_details', 'registered_at'
    ];

    protected $casts = [
        'payment_details' => 'array',
        'registered_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendance()
    {
        return $this->hasOne(EventAttendance::class, 'registration_id');
    }
}

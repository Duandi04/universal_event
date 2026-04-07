<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\EventDetail;
use App\Models\EventTarget;
use App\Models\EventRegistration;
use App\Models\EventAttendance;
use App\Models\CertificateTemplate;
use App\Models\Certificate;

class Event extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'organizer_id', 'title', 'slug', 'description', 
        'category', 'level', 'status', 'thumbnail'
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function detail()
    {
        return $this->hasOne(EventDetail::class);
    }

    public function targets()
    {
        return $this->hasMany(EventTarget::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function attendances()
    {
        return $this->hasMany(EventAttendance::class);
    }

    public function certificateTemplate()
    {
        return $this->hasOne(CertificateTemplate::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'PUBLISHED');
    }

    public function scopeUpcoming($query)
    {
        return $query->whereHas('detail', function ($q) {
            $q->where('start_date', '>', now());
        });
    }
}

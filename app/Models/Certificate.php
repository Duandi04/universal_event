<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;
use App\Models\User;
use App\Models\CertificateVerification;

class Certificate extends Model
{
    protected $fillable = [
        'event_id', 'user_id', 'certificate_number', 
        'file_path', 'qr_code', 'issued_at', 'downloaded_at'
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'downloaded_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifications()
    {
        return $this->hasMany(CertificateVerification::class);
    }
}

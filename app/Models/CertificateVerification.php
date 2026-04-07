<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Certificate;

class CertificateVerification extends Model
{
    protected $fillable = ['certificate_id', 'scanned_at', 'ip_address', 'user_agent'];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function certificate()
    {
        return $this->belongsTo(Certificate::class);
    }
}

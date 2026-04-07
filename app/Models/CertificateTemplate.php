<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class CertificateTemplate extends Model
{
    protected $fillable = ['event_id', 'name', 'background_path', 'layout_config', 'is_active'];

    protected $casts = [
        'layout_config' => 'array',
        'is_active' => 'boolean',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}

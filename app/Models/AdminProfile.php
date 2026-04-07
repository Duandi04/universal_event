<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AdminProfile extends Model
{
    protected $fillable = ['user_id', 'employee_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

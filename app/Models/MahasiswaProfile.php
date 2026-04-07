<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Fakultas;
use App\Models\ProgramStudi;

class MahasiswaProfile extends Model
{
    protected $fillable = ['user_id', 'nim', 'fakultas_id', 'prodi_id', 'semester', 'angkatan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function prodi()
    {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }
}

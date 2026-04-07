<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProgramStudi;

class Fakultas extends Model
{
    use HasFactory;
    protected $table = 'fakultas';
    protected $fillable = ['name', 'code'];

    public function prodi()
    {
        return $this->hasMany(ProgramStudi::class, 'fakultas_id');
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Spatie\Permission\Traits\HasRoles;
use App\Models\AdminProfile;
use App\Models\DosenProfile;
use App\Models\MahasiswaProfile;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    public function adminProfile()
    {
        return $this->hasOne(AdminProfile::class);
    }

    public function dosenProfile()
    {
        return $this->hasOne(DosenProfile::class);
    }

    public function mahasiswaProfile()
    {
        return $this->hasOne(MahasiswaProfile::class);
    }

    /**
     * Get the user's profile based on their role.
     */
    public function getProfileAttribute()
    {
        if ($this->hasRole('admin')) {
            return $this->adminProfile;
        }

        if ($this->hasRole('dosen')) {
            return $this->dosenProfile;
        }

        if ($this->hasRole('mahasiswa')) {
            return $this->mahasiswaProfile;
        }

        return $this->adminProfile ?: ($this->dosenProfile ?: $this->mahasiswaProfile);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

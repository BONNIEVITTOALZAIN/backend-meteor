<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'username',
        'password',
        'confirm_password',
        'role',
        'status',
        'barcode'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    public function jadwalMengajar()
    {
        return $this->hasMany(Jadwal::class, 'pengajar_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPengajar()
    {
        return $this->role === 'pengajar';
    }
    public function isSiswa()
    {
        return $this->role === 'siswa';
    }
}

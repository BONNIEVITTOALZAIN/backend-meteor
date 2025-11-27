<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwals';
    protected $fillable = [
        'hari',
        'waktu_mulai',
        'waktu_selesai',
        'jenis_id',
        'tingkatan_id',
        'kelas_id',
        'ruangan_id',
        'pengajar_id',
        'barcode'
    ];

    protected static function booted()
    {
        static::creating(function ($jadwal) {
            if (empty($jadwal->barcode)) {
                $jadwal->barcode = 'JDW-' . strtoupper(substr($jadwal->hari, 0, 3)) . '-' . Str::upper(Str::random(6));
            }
        });
    }

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'jenis_id');
    }
    public function tingkatan()
    {
        return $this->belongsTo(Tingkatan::class);
    }
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }
    public function pengajar()
    {
        return $this->belongsTo(User::class, 'pengajar_id');
    }
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'jadwal_id');
    }
}

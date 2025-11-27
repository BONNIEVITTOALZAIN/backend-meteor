<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensis';
    protected $fillable = ['siswa_id', 'jadwal_id', 'status', 'tanggal', 'keterangan'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        return response()->json(Jadwal::with(['jenis', 'tingkatan', 'kelas', 'ruangan', 'pengajar'])->get());
    }

    public function store(Request $r)
    {
        $r->validate([
            'hari' => 'required',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'jenis_id' => 'required|exists:jenis,id',
            'tingkatan_id' => 'required|exists:tingkatans,id',
            'kelas_id' => 'required|exists:kelas,id',
            'ruangan_id' => 'required|exists:ruangans,id',
            'pengajar_id' => 'required|exists:users,id'
        ]);
        $jadwal = Jadwal::create($r->only([
            'hari',
            'waktu_mulai',
            'waktu_selesai',
            'jenis_id',
            'tingkatan_id',
            'kelas_id',
            'ruangan_id',
            'pengajar_id'
        ]));
        return response()->json($jadwal, 201);
    }

    public function show(Jadwal $jadwal)
    {
        return response()->json($jadwal->load(['jenis', 'tingkatan', 'kelas', 'ruangan', 'pengajar']));
    }
    public function update(Request $r, Jadwal $jadwal)
    {
        $jadwal->update($r->only([
            'hari',
            'waktu_mulai',
            'waktu_selesai',
            'jenis_id',
            'tingkatan_id',
            'kelas_id',
            'ruangan_id',
            'pengajar_id'
        ]));
        return response()->json($jadwal);
    }
    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return response()->json(['message' => 'deleted']);
    }
}

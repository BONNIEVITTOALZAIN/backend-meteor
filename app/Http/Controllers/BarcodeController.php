<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use Illuminate\Support\Str;

class BarcodeController extends Controller
{
    public function index()
    {
        return response()->json(Jadwal::select('id', 'hari', 'waktu_mulai', 'waktu_selesai', 'barcode')->get());
    }

    public function generateForDay($hari)
    {
        $list = Jadwal::where('hari', $hari)->get();
        foreach ($list as $jadwal) {
            $jadwal->update(['barcode' => 'JDW-' . strtoupper(substr($hari, 0, 3)) . '-' . Str::upper(Str::random(6))]);
        }
        return response()->json(['message' => 'Barcode diperbarui', 'data' => $list]);
    }


    public function regenerateAll()
    {
        $list = Jadwal::all();
        foreach ($list as $jadwal) {
            $hari = $jadwal->hari;
            $jadwal->update(['barcode' => 'JDW-' . strtoupper(substr($hari, 0, 3)) . '-' . Str::upper(Str::random(6))]);
        }
        return response()->json(['message' => 'Semua barcode jadwal diperbarui']);
    }
}

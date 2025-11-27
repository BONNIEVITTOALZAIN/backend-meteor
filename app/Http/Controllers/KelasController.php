<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function kelasIndex()
    {
        return response()->json(Kelas::all());
    }
    public function kelasStore(Request $r)
    {
        $r->validate(['nama' => 'required']);
        return response()->json(Kelas::create($r->only('nama')), 201);
    }
    public function kelasUpdate(Request $r, Kelas $kelas)
    {
        $kelas->update($r->only('nama'));
        return response()->json($kelas);
    }
    public function kelasDelete(Kelas $kelas)
    {
        $kelas->delete();
        return response()->json(['message' => 'deleted']);
    }
}

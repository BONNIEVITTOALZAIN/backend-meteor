<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function ruanganIndex()
    {
        return response()->json(Ruangan::all());
    }
    public function ruanganStore(Request $r)
    {
        $r->validate(['nama' => 'required']);
        return response()->json(Ruangan::create($r->only('nama')), 201);
    }
    public function ruanganUpdate(Request $r, Ruangan $ruangan)
    {
        $ruangan->update($r->only('nama'));
        return response()->json($ruangan);
    }
    public function ruanganDelete(Ruangan $ruangan)
    {
        $ruangan->delete();
        return response()->json(['message' => 'deleted']);
    }
}

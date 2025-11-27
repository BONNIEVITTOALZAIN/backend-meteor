<?php

namespace App\Http\Controllers;

use App\Models\Tingkatan;
use Illuminate\Http\Request;

class TingkatanController extends Controller
{
    public function tingkatanIndex()
    {
        return response()->json(Tingkatan::all());
    }
    public function tingkatanStore(Request $r)
    {
        $r->validate(['nama' => 'required']);
        return response()->json(Tingkatan::create($r->only('nama')), 201);
    }
    public function tingkatanUpdate(Request $r, Tingkatan $tingkatan)
    {
        $tingkatan->update($r->only('nama'));
        return response()->json($tingkatan);
    }
    public function tingkatanDelete(Tingkatan $tingkatan)
    {
        $tingkatan->delete();
        return response()->json(['message' => 'deleted']);
    }
}

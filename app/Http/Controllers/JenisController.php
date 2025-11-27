<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function jenisIndex()
    {
        return response()->json(Jenis::all());
    }
    public function jenisStore(Request $r)
    {
        $r->validate(['nama' => 'required']);
        return response()->json(Jenis::create($r->only('nama')), 201);
    }
    public function jenisUpdate(Request $r, Jenis $jenis)
    {
        $jenis->update($r->only('nama'));
        return response()->json($jenis);
    }
    public function jenisDelete(Jenis $jenis)
    {
        $jenis->delete();
        return response()->json(['message' => 'deleted']);
    }
}

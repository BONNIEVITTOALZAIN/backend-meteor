<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        return response()->json(Pengumuman::latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'img' => 'nullable|string', 
        ]);

        $pengumuman = Pengumuman::create($request->all());
        return response()->json(['message' => 'Pengumuman berhasil ditambahkan', 'data' => $pengumuman]);
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'img' => 'nullable|string',
        ]);

        $pengumuman->update($request->all());
        return response()->json(['message' => 'Pengumuman berhasil diperbarui', 'data' => $pengumuman]);
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return response()->json(['message' => 'Pengumuman berhasil dihapus']);
    }
}

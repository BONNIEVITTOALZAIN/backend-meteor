<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    // Pengajar menandai absensi manual
    public function tandai(Request $r)
    {
        $r->validate([
            'siswa_id' => 'required|exists:users,id',
            'jadwal_id' => 'required|exists:jadwals,id',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable|string'
        ]);
        $tanggal = $r->tanggal ?? Carbon::today()->toDateString();

        $abs = Absensi::updateOrCreate(
            ['siswa_id' => $r->siswa_id, 'jadwal_id' => $r->jadwal_id, 'tanggal' => $tanggal],
            ['status' => $r->status, 'keterangan' => $r->keterangan]
        );

        return response()->json($abs);
    }

    // Scan barcode: mendukung 2 mode:
    // - barcode siswa -> cari jadwal aktif berdasarkan hari+jam lalu tandai hadir
    // - barcode jadwal  -> menerima jadwal barcode + siswa_id di request untuk tandai
    public function scan(Request $r)
    {
        $r->validate(['barcode' => 'required']);
        $barcode = $r->barcode;
        $now = Carbon::now();

        // 🔹 Cek apakah barcode milik siswa
        $siswa = User::where('barcode', $barcode)->where('role', 'siswa')->first();
        if ($siswa) {
            $hari = $now->isoFormat('dddd');
            $jam = $now->format('H:i:s');

            $jadwal = Jadwal::where('hari', $hari)
                ->where('waktu_mulai', '<=', $jam)
                ->where('waktu_selesai', '>=', $jam)
                ->first();

            if (!$jadwal) {
                return response()->json(['message' => 'Tidak ada jadwal aktif sekarang'], 404);
            }

            $absensi = Absensi::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'jadwal_id' => $jadwal->id,
                    'tanggal' => $now->toDateString()
                ],
                ['status' => 'Hadir', 'keterangan' => '']
            );

            return response()->json(['message' => 'Absensi berhasil', 'data' => $absensi]);
        }

        // 🔹 Jika barcode milik jadwal
        $jadwal = Jadwal::where('barcode', $barcode)->first();
        if ($jadwal) {
            if ($r->filled('siswa_id')) {
                $siswa = User::find($r->siswa_id);

                if (!$siswa || $siswa->role !== 'siswa') {
                    return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
                }

                $absensi = Absensi::updateOrCreate(
                    [
                        'siswa_id' => $siswa->id,
                        'jadwal_id' => $jadwal->id,
                        'tanggal' => $now->toDateString()
                    ],
                    ['status' => 'Hadir']
                );

                return response()->json(['message' => 'Absensi via barcode jadwal berhasil', 'data' => $absensi]);
            }

            return response()->json(['message' => 'Barcode jadwal valid', 'jadwal' => $jadwal]);
        }

        // 🔹 Jika barcode tidak ditemukan di siswa maupun jadwal
        return response()->json(['message' => 'Barcode tidak dikenal'], 404);
    }


    // Dashboard: rekap untuk siswa
    public function dashboard($siswa_id)
    {
        $rekap = Absensi::with('jadwal.jenis', 'jadwal.tingkatan', 'jadwal.kelas')
            ->where('siswa_id', $siswa_id)
            ->orderBy('tanggal', 'desc')->get();
        return response()->json($rekap);
    }

    // Rekap kelas / per jadwal (admin)
    public function rekapByJadwal($jadwal_id)
    {
        $data = Absensi::with('siswa')->where('jadwal_id', $jadwal_id)->orderBy('tanggal', 'desc')->get();
        return response()->json($data);
    }

    public function index()
    {
        $absensi = Absensi::with([
            'siswa',
            'jadwal.jenis',
            'jadwal.kelas',
            'jadwal.ruangan',
            'jadwal.tingkatan',
            'jadwal.pengajar'
        ])->get();

        return response()->json($absensi);
    }
}

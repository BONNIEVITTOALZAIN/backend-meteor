<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function userStore(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,pengajar,siswa',
            'status' => 'required|in:1,0'
        ]);
        $user = User::create([
            'nama' => $req->nama,
            'email' => $req->email,
            'username' => $req->username,
            'password' => Hash::make($req->password),
            'role' => $req->role,
            'status' => $req->status,
            'barcode' => $req->barcode ?? null
        ]);
        return response()->json($user, 201);
    }

    public function userUpdate(Request $req, User $user)
    {
        $req->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'username' => 'required|unique:users,username,' . $user->id,
            'password' => 'nullable|min:6',
            'confirm_password' => 'nullable|same:password',
            'role' => 'required|in:admin,pengajar,siswa',
            'status' => 'required|boolean|in:1,0'
        ]);

        $user->update([
            'nama' => $req->nama,
            'email' => $req->email,
            'username' => $req->username,
            'role' => $req->role,
            'status' => $req->status,
            'barcode' => $req->barcode ?? $user->barcode,
            'password' => $req->password ? Hash::make($req->password) : $user->password,
        ]);

        return response()->json([
            'message' => 'User updated successfully',
            'data' => $user
        ]);
    }



    public function userDelete(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'deleted']);
    }

    public function userIndex()
    {
        $users = User::all();
        return response()->json($users);
    }

    public function dashboardStats()
    {
        return response()->json([
            'total_users' => User::count(),
            'total_pengajar' => User::where('role', 'pengajar')->count(),
            'total_siswa' => User::where('role', 'siswa')->count(),
            'total_admin' => User::where('role', 'admin')->count(),
            'total_jadwal' => Jadwal::count(),
            'latest_users' => User::latest()->take(5)->get(),
        ]);
    }

    public function dashboardPengajar(Request $request)
    {
        $user = $request->user();

        // ✅ Hitung jumlah kelas berdasarkan jadwal unik
        $totalKelas = Jadwal::where('pengajar_id', $user->id)
            ->distinct('kelas_id')
            ->count('kelas_id');

        // ✅ Hitung siswa aktif (opsional: bisa difilter sesuai kelas pengajar)
        $totalSiswaAktif = User::where('role', 'siswa')->count();

        return response()->json([
            'total_kelas' => $totalKelas,
            'total_siswa_aktif' => $totalSiswaAktif,
        ]);
    }

    public function userResetPassword(Request $req, User $user)
    {
        $req->validate([
            'old_password' => 'required',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password',
        ]);


        if (!auth()->check()) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }


        if (auth()->id() !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!Hash::check($req->old_password, $user->password)) {
            return response()->json(['message' => 'Kata sandi lama salah'], 400);
        }


        $user->update([
            'password' => Hash::make($req->password)
        ]);

        return response()->json(['message' => 'Password berhasil diubah']);
    }

    public function verifyPassword(Request $request)
    {
        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Password salah'], 401);
        }

        return response()->json(['message' => 'Password benar'], 200);
    }
}

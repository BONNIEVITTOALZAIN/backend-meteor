<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Jadwal;
use App\Models\Jenis;
use App\Models\Kelas;
use App\Models\Ruangan;
use App\Models\Tingkatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
        $guru = User::create([
            'nama' => 'pengajar',
            'email' => 'guru@example.com',
            'username' => 'pengajar',
            'password' => Hash::make('pengajar'),
            'role' => 'pengajar'
        ]);


        // referensi
        $calistung = Jenis::create(['nama' => 'Calistung']);
        $english = Jenis::create(['nama' => 'English']);

        $tCal = Tingkatan::create(['nama' => 'Calistung']);
        $tP1  = Tingkatan::create(['nama' => 'Primary One']);
        $tP2  = Tingkatan::create(['nama' => 'Primary Two']);

        $membaca = Kelas::create(['nama' => 'Membaca']);
        $book1 = Kelas::create(['nama' => 'Book 1']);
        $book2 = Kelas::create(['nama' => 'Book 2']);
        $book3 = Kelas::create(['nama' => 'Book 3']);
        $book4 = Kelas::create(['nama' => 'Book 4']);
        $book5 = Kelas::create(['nama' => 'Book 5']);
        $book6 = Kelas::create(['nama' => 'Book 6']);
        $book7 = Kelas::create(['nama' => 'Book 7']);

        $sun = Ruangan::create(['nama' => 'Sun Class']);
        $moon = Ruangan::create(['nama' => 'Moon Class']);
        $star = Ruangan::create(['nama' => 'Star Class']);

        // Jadwal: Senin dan Kamis - 14:30–15:30 (two kelas)
        Jadwal::create([
            'hari' => 'Senin',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $calistung->id,
            'tingkatan_id' => $tCal->id,
            'kelas_id' => $membaca->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);
        Jadwal::create([
            'hari' => 'Senin',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP1->id,
            'kelas_id' => $book1->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);

        // Senin - 15:30–16:30
        Jadwal::create([
            'hari' => 'Senin',
            'waktu_mulai' => '15:30:00',
            'waktu_selesai' => '16:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP1->id,
            'kelas_id' => $book3->id,
            'ruangan_id' => $moon->id,
            'pengajar_id' => $guru->id
        ]);

        // Senin - 16:30–17:30
        Jadwal::create([
            'hari' => 'Senin',
            'waktu_mulai' => '16:30:00',
            'waktu_selesai' => '17:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP2->id,
            'kelas_id' => $book7->id,
            'ruangan_id' => $sun->id,
            'pengajar_id' => $guru->id
        ]);

        // copy same jadwal untuk Kamis
        // ... (bisa duplicate dengan 'hari'=>'Kamis')
        Jadwal::create([
            'hari' => 'Kamis',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $calistung->id,
            'tingkatan_id' => $tCal->id,
            'kelas_id' => $membaca->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);
        Jadwal::create([
            'hari' => 'Kamis',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP1->id,
            'kelas_id' => $book1->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);

        // Rabu - 14:30–15:30
        Jadwal::create([
            'hari' => 'Rabu',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $calistung->id,
            'tingkatan_id' => $tCal->id,
            'kelas_id' => $membaca->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);
        Jadwal::create([
            'hari' => 'Rabu',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP1->id,
            'kelas_id' => Kelas::create(['nama' => 'Book 2'])->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);

        // Rabu - 15:30–16:30
        Jadwal::create([
            'hari' => 'Rabu',
            'waktu_mulai' => '15:30:00',
            'waktu_selesai' => '16:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP2->id,
            'kelas_id' => Kelas::create(['nama' => 'Book 5'])->id,
            'ruangan_id' => $moon->id,
            'pengajar_id' => $guru->id
        ]);

        // Rabu - 16:30–17:30
        Jadwal::create([
            'hari' => 'Rabu',
            'waktu_mulai' => '16:30:00',
            'waktu_selesai' => '17:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP2->id,
            'kelas_id' => Kelas::create(['nama' => 'Book 6'])->id,
            'ruangan_id' => $moon->id,
            'pengajar_id' => $guru->id
        ]);

        // ==================================================================
        // Jumat - 14:30–15:30
        Jadwal::create([
            'hari' => 'Jumat',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $calistung->id,
            'tingkatan_id' => $tCal->id,
            'kelas_id' => $membaca->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);
        Jadwal::create([
            'hari' => 'Jumat',
            'waktu_mulai' => '14:30:00',
            'waktu_selesai' => '15:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP1->id,
            'kelas_id' => Kelas::create(['nama' => 'Book 2'])->id,
            'ruangan_id' => $star->id,
            'pengajar_id' => $guru->id
        ]);

        // Jumat - 15:30–16:30
        Jadwal::create([
            'hari' => 'Jumat',
            'waktu_mulai' => '15:30:00',
            'waktu_selesai' => '16:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP2->id,
            'kelas_id' => Kelas::create(['nama' => 'Book 5'])->id,
            'ruangan_id' => $moon->id,
            'pengajar_id' => $guru->id
        ]);

        // Jumat - 16:30–17:30
        Jadwal::create([
            'hari' => 'Jumat',
            'waktu_mulai' => '16:30:00',
            'waktu_selesai' => '17:30:00',
            'jenis_id' => $english->id,
            'tingkatan_id' => $tP2->id,
            'kelas_id' => Kelas::create(['nama' => 'Book 6'])->id,
            'ruangan_id' => $moon->id,
            'pengajar_id' => $guru->id
        ]);
    }
}

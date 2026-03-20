<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\KalenderAkademik;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\OrangTua;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        $admin = User::create([
            'name'     => 'Admin SDN 103',
            'email'    => 'admin@sdn103.sch.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // 2. Kelas
        $kelas1 = Kelas::create(['nama' => 'Kelas 1A', 'wali_kelas_id' => null]);
        $kelas2 = Kelas::create(['nama' => 'Kelas 2A', 'wali_kelas_id' => null]);
        $kelas3 = Kelas::create(['nama' => 'Kelas 3A', 'wali_kelas_id' => null]);

        // 3. Mata Pelajaran
        $mapels = [
            ['nama' => 'Matematika',     'kode' => 'MTK'],
            ['nama' => 'Bahasa Indonesia','kode' => 'BIN'],
            ['nama' => 'IPA',            'kode' => 'IPA'],
            ['nama' => 'IPS',            'kode' => 'IPS'],
            ['nama' => 'Bahasa Inggris', 'kode' => 'BIG'],
        ];
        foreach ($mapels as $m) {
            Mapel::create($m);
        }
        $mapel1 = Mapel::first();

        // 4. Guru
        $guruUser = User::create([
            'name'     => 'Budi Santoso, S.Pd',
            'email'    => 'guru@sdn103.sch.id',
            'password' => Hash::make('password'),
            'role'     => 'guru',
        ]);
        $guru = Guru::create([
            'user_id'      => $guruUser->id,
            'nip'          => '198001012006041001',
            'spesialisasi' => 'Matematika',
        ]);

        // Update wali kelas
        $kelas1->update(['wali_kelas_id' => $guruUser->id]);

        // 5. Jadwal
        Jadwal::create([
            'kelas_id'   => $kelas1->id,
            'mapel_id'   => $mapel1->id,
            'guru_id'    => $guru->id,
            'hari'       => 'Senin',
            'jam_mulai'  => '07:30',
            'jam_selesai'=> '09:00',
        ]);

        // 6. Siswa
        $siswaUser = User::create([
            'name'     => 'Andi Pratama',
            'email'    => 'siswa@sdn103.sch.id',
            'password' => Hash::make('password'),
            'role'     => 'siswa',
        ]);
        $siswa = Siswa::create([
            'user_id'  => $siswaUser->id,
            'nis'      => '2024001',
            'kelas_id' => $kelas1->id,
            'alamat'   => 'Jl. Contoh No. 10, Manado',
        ]);

        // 7. Orang Tua
        $ortuUser = User::create([
            'name'     => 'Siti Pratama',
            'email'    => 'ortu@sdn103.sch.id',
            'password' => Hash::make('password'),
            'role'     => 'orang_tua',
        ]);
        OrangTua::create([
            'user_id'   => $ortuUser->id,
            'siswa_id'  => $siswa->id,
            'pekerjaan' => 'Wiraswasta',
            'telepon'   => '08123456789',
        ]);

        // 8. Berita
        foreach (range(1, 6) as $i) {
            $judul = "Berita Sekolah #{$i} - SDN 103 Manado";
            Berita::create([
                'judul'        => $judul,
                'slug'         => Str::slug($judul) . "-{$i}",
                'konten'       => "Ini adalah konten berita ke-{$i}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.",
                'author_id'    => $admin->id,
                'published_at' => now()->subDays($i),
            ]);
        }

        // 9. Pengumuman
        Pengumuman::create([
            'judul'       => 'Selamat Datang di Sistem SDN 103 Manado',
            'konten'      => 'Sistem informasi akademik SDN 103 Manado kini telah resmi diluncurkan. Seluruh warga sekolah dapat memanfaatkan sistem ini untuk keperluan akademik.',
            'target_role' => 'all',
        ]);
        Pengumuman::create([
            'judul'       => 'Jadwal Ujian Tengah Semester',
            'konten'      => 'UTS akan dilaksanakan pada minggu ketiga bulan April. Siswa diharapkan mempersiapkan diri.',
            'target_role' => 'siswa',
        ]);

        // 10. Kalender Akademik
        KalenderAkademik::insert([
            ['nama_kegiatan' => 'Tahun Ajaran Baru',        'tanggal_mulai' => '2025-07-14', 'tanggal_selesai' => '2025-07-14', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kegiatan' => 'Ujian Tengah Semester I',  'tanggal_mulai' => '2025-10-06', 'tanggal_selesai' => '2025-10-10', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kegiatan' => 'Ujian Akhir Semester I',   'tanggal_mulai' => '2025-12-08', 'tanggal_selesai' => '2025-12-12', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kegiatan' => 'Libur Semester I',         'tanggal_mulai' => '2025-12-22', 'tanggal_selesai' => '2026-01-05', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

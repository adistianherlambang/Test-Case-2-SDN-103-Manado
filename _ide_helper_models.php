<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $judul
 * @property string $slug
 * @property string $konten
 * @property string|null $image
 * @property int $author_id
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $author
 * @method static \Database\Factories\BeritaFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereAuthorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereKonten($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Berita whereUpdatedAt($value)
 */
	class Berita extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string|null $nip
 * @property string|null $nuptk
 * @property string|null $spesialisasi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jadwal> $jadwals
 * @property-read int|null $jadwals_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Materi> $materis
 * @property-read int|null $materis_count
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\GuruFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereNuptk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereSpesialisasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereUserId($value)
 */
	class Guru extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $kelas_id
 * @property int $mapel_id
 * @property int $guru_id
 * @property string $hari
 * @property string $jam_mulai
 * @property string $jam_selesai
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Guru $guru
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Mapel $mapel
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Presensi> $presensis
 * @property-read int|null $presensis_count
 * @method static \Database\Factories\JadwalFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereHari($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereMapelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereUpdatedAt($value)
 */
	class Jadwal extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_kegiatan
 * @property \Illuminate\Support\Carbon $tanggal_mulai
 * @property \Illuminate\Support\Carbon $tanggal_selesai
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\KalenderAkademikFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik whereNamaKegiatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik whereTanggalMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik whereTanggalSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KalenderAkademik whereUpdatedAt($value)
 */
	class KalenderAkademik extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property int|null $wali_kelas_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jadwal> $jadwals
 * @property-read int|null $jadwals_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswas
 * @property-read int|null $siswas_count
 * @property-read \App\Models\User|null $waliKelas
 * @method static \Database\Factories\KelasFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereWaliKelasId($value)
 */
	class Kelas extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string $kode
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jadwal> $jadwals
 * @property-read int|null $jadwals_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereUpdatedAt($value)
 */
	class Mapel extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $guru_id
 * @property int $kelas_id
 * @property int $mapel_id
 * @property string $judul
 * @property string|null $deskripsi
 * @property string|null $file_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Guru $guru
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Mapel $mapel
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tugas> $tugas
 * @property-read int|null $tugas_count
 * @method static \Database\Factories\MateriFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereMapelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereUpdatedAt($value)
 */
	class Materi extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $siswa_id
 * @property int $mapel_id
 * @property string $jenis
 * @property numeric $skor
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Mapel $mapel
 * @property-read \App\Models\Siswa $siswa
 * @method static \Database\Factories\NilaiFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereJenis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereMapelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereSkor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereUpdatedAt($value)
 */
	class Nilai extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $siswa_id
 * @property string|null $pekerjaan
 * @property string|null $telepon
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\OrangTuaFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua wherePekerjaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrangTua whereUserId($value)
 */
	class OrangTua extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $pelapor_id
 * @property string $judul
 * @property string $deskripsi
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $pelapor
 * @method static \Database\Factories\PengaduanFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan wherePelaporId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereUpdatedAt($value)
 */
	class Pengaduan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $tugas_id
 * @property int $siswa_id
 * @property string $file_path
 * @property numeric|null $skor
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\Tugas $tugas
 * @method static \Database\Factories\PengumpulanTugasFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereSkor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereTugasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereUpdatedAt($value)
 */
	class PengumpulanTugas extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $judul
 * @property string $konten
 * @property string $target_role
 * @property int|null $kelas_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Kelas|null $kelas
 * @method static \Database\Factories\PengumumanFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman whereKonten($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman whereTargetRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman whereUpdatedAt($value)
 */
	class Pengumuman extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $siswa_id
 * @property int $jadwal_id
 * @property string $tanggal
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Jadwal $jadwal
 * @property-read \App\Models\Siswa $siswa
 * @method static \Database\Factories\PresensiFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi whereJadwalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Presensi whereUpdatedAt($value)
 */
	class Presensi extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $nis
 * @property string|null $nisn
 * @property int|null $kelas_id
 * @property string|null $alamat
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Kelas|null $kelas
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Nilai> $nilais
 * @property-read int|null $nilais_count
 * @property-read \App\Models\OrangTua|null $orangTua
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PengumpulanTugas> $pengumpulanTugas
 * @property-read int|null $pengumpulan_tugas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Presensi> $presensis
 * @property-read int|null $presensis_count
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\SiswaFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereNis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereNisn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereUserId($value)
 */
	class Siswa extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $materi_id
 * @property string $judul
 * @property string|null $deskripsi
 * @property \Illuminate\Support\Carbon $deadline
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Materi $materi
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PengumpulanTugas> $pengumpulanTugas
 * @property-read int|null $pengumpulan_tugas_count
 * @method static \Database\Factories\TugasFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas whereDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas whereMateriId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tugas whereUpdatedAt($value)
 */
	class Tugas extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Guru|null $guru
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\OrangTua|null $orangTua
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}


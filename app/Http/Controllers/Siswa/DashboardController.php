<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\PengumpulanTugas;
use App\Models\Presensi;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function siswa()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan untuk akun ini. Hubungi administrator.');
        }

        return $siswa;
    }

    public function index()
    {
        $siswa = $this->siswa()->load(['kelas', 'user']);
        $notifikasi = Pengumuman::where(function ($q) use ($siswa) {
            $q->where('target_role', 'siswa')
              ->orWhere('target_role', 'all')
              ->orWhere('kelas_id', $siswa->kelas_id);
        })->latest()->limit(5)->get();

        $nilaiRekap = Nilai::where('siswa_id', $siswa->id)->with('mapel')->get();
        return view('siswa.dashboard', compact('siswa', 'notifikasi', 'nilaiRekap'));
    }

    public function jadwal()
    {
        $siswa   = $this->siswa();
        $jadwals = Jadwal::with(['mapel', 'guru.user'])
            ->where('kelas_id', $siswa->kelas_id)->get();
        return view('siswa.jadwal', compact('jadwals'));
    }

    public function materi()
    {
        $siswa   = $this->siswa();
        $materis = Materi::with(['guru.user', 'mapel'])
            ->where('kelas_id', $siswa->kelas_id)
            ->latest()->paginate(10);
        return view('siswa.materi', compact('materis'));
    }

    public function tugas()
    {
        $siswa   = $this->siswa();
        $tugas   = Tugas::whereHas('materi', fn($q) => $q->where('kelas_id', $siswa->kelas_id))
            ->with(['materi.mapel', 'pengumpulanTugas' => fn($q) => $q->where('siswa_id', $siswa->id)])
            ->latest()->paginate(10);
        return view('siswa.tugas', compact('tugas'));
    }

    public function kumpulTugas(Request $request, Tugas $tugas)
    {
        $request->validate(['file' => 'required|file|max:10240']);
        $filePath = $request->file('file')->store('pengumpulan', 'public');
        PengumpulanTugas::updateOrCreate(
            ['tugas_id' => $tugas->id, 'siswa_id' => $this->siswa()->id],
            ['file_path' => $filePath]
        );
        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function nilai()
    {
        $nilais = Nilai::where('siswa_id', $this->siswa()->id)
            ->with('mapel')->get()->groupBy('mapel.nama');
        return view('siswa.nilai', compact('nilais'));
    }

    public function presensi()
    {
        $presensis = Presensi::where('siswa_id', $this->siswa()->id)
            ->with('jadwal.mapel')->orderByDesc('tanggal')->paginate(20);
        return view('siswa.presensi', compact('presensis'));
    }

    public function pengumuman()
    {
        $siswa = $this->siswa();
        $pengumuman = Pengumuman::where(function ($q) use ($siswa) {
            $q->where('target_role', 'siswa')
              ->orWhere('target_role', 'all')
              ->orWhere('kelas_id', $siswa->kelas_id);
        })->latest()->paginate(10);
        return view('siswa.pengumuman', compact('pengumuman'));
    }
}

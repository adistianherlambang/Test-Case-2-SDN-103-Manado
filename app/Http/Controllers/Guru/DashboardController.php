<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function guru()
    {
        return Auth::user()->guru;
    }

    public function index()
    {
        $guru    = $this->guru();
        $jadwals = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $guru->id)
            ->get();
        $notifikasi = Pengumuman::where('target_role', 'guru')
            ->orWhere('target_role', 'all')
            ->latest()->limit(5)->get();

        return view('guru.dashboard', compact('guru', 'jadwals', 'notifikasi'));
    }

    public function jadwal()
    {
        $jadwals = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $this->guru()->id)
            ->get();
        return view('guru.jadwal', compact('jadwals'));
    }

    public function materi()
    {
        $guru    = $this->guru();
        $materis = Materi::where('guru_id', $guru->id)->with(['kelas', 'mapel'])->latest()->paginate(10);
        $jadwals = Jadwal::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get();
        return view('guru.materi', compact('materis', 'jadwals'));
    }

    public function storeMateri(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'file'     => 'nullable|file|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materi', 'public');
        }

        Materi::create([
            'guru_id'   => $this->guru()->id,
            'kelas_id'  => $request->kelas_id,
            'mapel_id'  => $request->mapel_id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
        ]);

        return redirect()->route('guru.materi')->with('success', 'Materi berhasil diunggah.');
    }

    public function tugas()
    {
        $tugas = Tugas::whereHas('materi', fn($q) => $q->where('guru_id', $this->guru()->id))
            ->with(['materi.kelas'])
            ->latest()->paginate(10);
        $materis = Materi::where('guru_id', $this->guru()->id)->get();
        return view('guru.tugas', compact('tugas', 'materis'));
    }

    public function storeTugas(Request $request)
    {
        $request->validate([
            'materi_id' => 'required|exists:materis,id',
            'judul'     => 'required|string',
            'deadline'  => 'required|date',
        ]);
        Tugas::create($request->only('materi_id', 'judul', 'deskripsi', 'deadline'));
        return redirect()->route('guru.tugas')->with('success', 'Tugas berhasil dibuat.');
    }

    public function nilai()
    {
        $guru = $this->guru();
        $jadwals = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $guru->id)->get();
        $kelas_ids = $jadwals->pluck('kelas_id')->unique();
        $siswas = Siswa::with(['user', 'nilais.mapel'])
            ->whereIn('kelas_id', $kelas_ids)->get();
        return view('guru.nilai', compact('siswas', 'jadwals'));
    }

    public function storeNilai(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'jenis'    => 'required|in:tugas,uts,uas',
            'skor'     => 'required|numeric|min:0|max:100',
        ]);

        Nilai::updateOrCreate(
            ['siswa_id' => $request->siswa_id, 'mapel_id' => $request->mapel_id, 'jenis' => $request->jenis],
            ['skor' => $request->skor]
        );
        return back()->with('success', 'Nilai disimpan.');
    }

    public function presensi(Request $request)
    {
        $jadwals = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $this->guru()->id)->get();

        $siswas = collect();
        if ($request->kelas_id) {
            $siswas = Siswa::with('user')
                ->where('kelas_id', $request->kelas_id)
                ->get();
        }

        return view('guru.presensi', compact('jadwals', 'siswas'));
    }

    public function storePresensi(Request $request)
    {
        $request->validate([
            'jadwal_id'     => 'required|exists:jadwals,id',
            'tanggal'       => 'required|date',
            'presensi'      => 'required|array',
            'presensi.*'    => 'in:hadir,izin,sakit,alfa',
        ]);

        foreach ($request->presensi as $siswa_id => $status) {
            Presensi::updateOrCreate(
                ['siswa_id' => $siswa_id, 'jadwal_id' => $request->jadwal_id, 'tanggal' => $request->tanggal],
                ['status' => $status]
            );
        }
        return back()->with('success', 'Presensi tersimpan.');
    }
}

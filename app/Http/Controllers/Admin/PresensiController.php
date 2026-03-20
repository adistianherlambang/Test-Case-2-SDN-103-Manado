<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Kelas;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Presensi::with(['siswa.user', 'jadwal.mapel', 'jadwal.kelas']);

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }
        if ($request->filled('kelas_id')) {
            $query->whereHas('jadwal', fn($j) => $j->where('kelas_id', $request->kelas_id));
        }

        $presensis = $query->latest('tanggal')->paginate(20)->withQueryString();
        $kelas     = Kelas::all();
        return view('admin.presensi.index', compact('presensis', 'kelas'));
    }

    public function create()
    {
        $siswas  = Siswa::with('user')->get();
        $jadwals = Jadwal::with(['kelas', 'mapel'])->get();
        $statuses = ['hadir', 'sakit', 'izin', 'alpha'];
        return view('admin.presensi.create', compact('siswas', 'jadwals', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'  => 'required|exists:siswas,id',
            'jadwal_id' => 'required|exists:jadwals,id',
            'tanggal'   => 'required|date',
            'status'    => 'required|in:hadir,sakit,izin,alpha',
        ]);

        Presensi::create($request->only('siswa_id', 'jadwal_id', 'tanggal', 'status'));

        return redirect()->route('admin.presensi.index')->with('success', 'Presensi berhasil disimpan.');
    }

    public function edit(Presensi $presensi)
    {
        $siswas   = Siswa::with('user')->get();
        $jadwals  = Jadwal::with(['kelas', 'mapel'])->get();
        $statuses = ['hadir', 'sakit', 'izin', 'alpha'];
        return view('admin.presensi.edit', compact('presensi', 'siswas', 'jadwals', 'statuses'));
    }

    public function update(Request $request, Presensi $presensi)
    {
        $request->validate([
            'siswa_id'  => 'required|exists:siswas,id',
            'jadwal_id' => 'required|exists:jadwals,id',
            'tanggal'   => 'required|date',
            'status'    => 'required|in:hadir,sakit,izin,alpha',
        ]);

        $presensi->update($request->only('siswa_id', 'jadwal_id', 'tanggal', 'status'));

        return redirect()->route('admin.presensi.index')->with('success', 'Presensi diperbarui.');
    }

    public function destroy(Presensi $presensi)
    {
        $presensi->delete();
        return redirect()->route('admin.presensi.index')->with('success', 'Presensi dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['kelas', 'mapel', 'guru.user']);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $jadwals = $query->orderBy('hari')->orderBy('jam_mulai')->paginate(20)->withQueryString();
        $kelas   = Kelas::all();
        return view('admin.jadwal.index', compact('jadwals', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $mapels = Mapel::all();
        $gurus  = Guru::with('user')->get();
        $haris  = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        return view('admin.jadwal.create', compact('kelas', 'mapels', 'gurus', 'haris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'    => 'required|exists:kelas,id',
            'mapel_id'    => 'required|exists:mapels,id',
            'guru_id'     => 'required|exists:gurus,id',
            'hari'        => 'required|string',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        Jadwal::create($request->only('kelas_id', 'mapel_id', 'guru_id', 'hari', 'jam_mulai', 'jam_selesai'));

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $kelas  = Kelas::all();
        $mapels = Mapel::all();
        $gurus  = Guru::with('user')->get();
        $haris  = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        return view('admin.jadwal.edit', compact('jadwal', 'kelas', 'mapels', 'gurus', 'haris'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'kelas_id'    => 'required|exists:kelas,id',
            'mapel_id'    => 'required|exists:mapels,id',
            'guru_id'     => 'required|exists:gurus,id',
            'hari'        => 'required|string',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required',
        ]);

        $jadwal->update($request->only('kelas_id', 'mapel_id', 'guru_id', 'hari', 'jam_mulai', 'jam_selesai'));

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal dihapus.');
    }
}

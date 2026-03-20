<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Nilai::with(['siswa.user', 'mapel']);

        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        $nilais = $query->latest()->paginate(20)->withQueryString();
        $mapels = Mapel::all();
        $siswas = Siswa::with('user')->get();
        return view('admin.nilai.index', compact('nilais', 'mapels', 'siswas'));
    }

    public function create()
    {
        $siswas = Siswa::with('user')->get();
        $mapels = Mapel::all();
        $jenis  = ['UH', 'UTS', 'UAS', 'Tugas'];
        return view('admin.nilai.create', compact('siswas', 'mapels', 'jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'jenis'    => 'required|string',
            'skor'     => 'required|numeric|min:0|max:100',
        ]);

        Nilai::create($request->only('siswa_id', 'mapel_id', 'jenis', 'skor'));

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil disimpan.');
    }

    public function edit(Nilai $nilai)
    {
        $siswas = Siswa::with('user')->get();
        $mapels = Mapel::all();
        $jenis  = ['UH', 'UTS', 'UAS', 'Tugas'];
        return view('admin.nilai.edit', compact('nilai', 'siswas', 'mapels', 'jenis'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'jenis'    => 'required|string',
            'skor'     => 'required|numeric|min:0|max:100',
        ]);

        $nilai->update($request->only('siswa_id', 'mapel_id', 'jenis', 'skor'));

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $query = Materi::with(['guru.user', 'kelas', 'mapel']);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $materis = $query->latest()->paginate(15)->withQueryString();
        $kelas   = Kelas::all();
        return view('admin.materi.index', compact('materis', 'kelas'));
    }

    public function create()
    {
        $gurus  = Guru::with('user')->get();
        $kelas  = Kelas::all();
        $mapels = Mapel::all();
        return view('admin.materi.create', compact('gurus', 'kelas', 'mapels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id'   => 'required|exists:gurus,id',
            'kelas_id'  => 'required|exists:kelas,id',
            'mapel_id'  => 'required|exists:mapels,id',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file'      => 'nullable|file|max:20480',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materi', 'public');
        }

        Materi::create([
            'guru_id'   => $request->guru_id,
            'kelas_id'  => $request->kelas_id,
            'mapel_id'  => $request->mapel_id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
        ]);

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Materi $materi)
    {
        $gurus  = Guru::with('user')->get();
        $kelas  = Kelas::all();
        $mapels = Mapel::all();
        return view('admin.materi.edit', compact('materi', 'gurus', 'kelas', 'mapels'));
    }

    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'guru_id'   => 'required|exists:gurus,id',
            'kelas_id'  => 'required|exists:kelas,id',
            'mapel_id'  => 'required|exists:mapels,id',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file'      => 'nullable|file|max:20480',
        ]);

        $data = $request->only('guru_id', 'kelas_id', 'mapel_id', 'judul', 'deskripsi');

        if ($request->hasFile('file')) {
            if ($materi->file_path) Storage::disk('public')->delete($materi->file_path);
            $data['file_path'] = $request->file('file')->store('materi', 'public');
        }

        $materi->update($data);

        return redirect()->route('admin.materi.index')->with('success', 'Materi diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        if ($materi->file_path) Storage::disk('public')->delete($materi->file_path);
        $materi->delete();
        return redirect()->route('admin.materi.index')->with('success', 'Materi dihapus.');
    }
}

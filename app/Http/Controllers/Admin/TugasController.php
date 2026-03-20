<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Materi;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Tugas::with('materi.kelas');

        $tugas = $query->latest()->paginate(15)->withQueryString();
        return view('admin.tugas.index', compact('tugas'));
    }

    public function create()
    {
        $materis = Materi::with(['kelas', 'mapel'])->get();
        return view('admin.tugas.create', compact('materis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materi_id'  => 'required|exists:materis,id',
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'deadline'   => 'required|date',
        ]);

        Tugas::create($request->only('materi_id', 'judul', 'deskripsi', 'deadline'));

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Tugas $tugas)
    {
        $materis = Materi::with(['kelas', 'mapel'])->get();
        return view('admin.tugas.edit', compact('tugas', 'materis'));
    }

    public function update(Request $request, Tugas $tugas)
    {
        $request->validate([
            'materi_id'  => 'required|exists:materis,id',
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'deadline'   => 'required|date',
        ]);

        $tugas->update($request->only('materi_id', 'judul', 'deskripsi', 'deadline'));

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas diperbarui.');
    }

    public function destroy(Tugas $tugas)
    {
        $tugas->delete();
        return redirect()->route('admin.tugas.index')->with('success', 'Tugas dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\Kelas;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengumuman::with('kelas');

        if ($request->filled('target_role')) {
            $query->where('target_role', $request->target_role);
        }

        $pengumumans = $query->latest()->paginate(15)->withQueryString();
        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $roles = ['semua', 'siswa', 'guru', 'orang_tua'];
        return view('admin.pengumuman.create', compact('kelas', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'konten'      => 'required|string',
            'target_role' => 'required|string',
            'kelas_id'    => 'nullable|exists:kelas,id',
        ]);

        Pengumuman::create($request->only('judul', 'konten', 'target_role', 'kelas_id'));

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        $kelas = Kelas::all();
        $roles = ['semua', 'siswa', 'guru', 'orang_tua'];
        return view('admin.pengumuman.edit', compact('pengumuman', 'kelas', 'roles'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'konten'      => 'required|string',
            'target_role' => 'required|string',
            'kelas_id'    => 'nullable|exists:kelas,id',
        ]);

        $pengumuman->update($request->only('judul', 'konten', 'target_role', 'kelas_id'));

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman dihapus.');
    }
}

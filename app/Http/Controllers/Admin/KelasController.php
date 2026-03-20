<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('waliKelas')->withCount('siswas')->latest()->paginate(20);
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $guruUsers = User::where('role', 'guru')->get();
        return view('admin.kelas.create', compact('guruUsers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100|unique:kelas',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        Kelas::create($request->only('nama', 'wali_kelas_id'));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        $guruUsers = User::where('role', 'guru')->get();
        return view('admin.kelas.edit', compact('kelas', 'guruUsers'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama'          => 'required|string|max:100|unique:kelas,nama,' . $kelas->id,
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        $kelas->update($request->only('nama', 'wali_kelas_id'));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas dihapus.');
    }
}

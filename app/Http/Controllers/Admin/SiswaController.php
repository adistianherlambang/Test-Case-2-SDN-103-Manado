<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with(['user', 'kelas'])->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"))
                  ->orWhere('nis', 'like', "%{$q}%");
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $siswas = $query->paginate(15)->withQueryString();
        $kelas  = Kelas::all();
        return view('admin.siswa.index', compact('siswas', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'nis'      => 'required|unique:siswas',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
        ]);

        Siswa::create([
            'user_id'  => $user->id,
            'nis'      => $request->nis,
            'nisn'     => $request->nisn,
            'kelas_id' => $request->kelas_id,
            'alamat'   => $request->alamat,
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::all();
        $siswa->load('user');
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'name'     => 'required',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $siswa->user->update(['name' => $request->name]);
        $siswa->update([
            'kelas_id' => $request->kelas_id,
            'alamat'   => $request->alamat,
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->user->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa dihapus.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['user', 'kelas', 'nilais.mapel', 'presensis']);
        return view('admin.siswa.show', compact('siswa'));
    }
}

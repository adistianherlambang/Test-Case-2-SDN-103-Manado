<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::with('user')->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"))
                  ->orWhere('nip', 'like', "%{$q}%");
        }

        $gurus = $query->paginate(15)->withQueryString();
        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users',
            'password'    => 'required|min:6',
            'nip'         => 'nullable|string|unique:gurus',
            'nuptk'       => 'nullable|string',
            'spesialisasi'=> 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
        ]);

        Guru::create([
            'user_id'      => $user->id,
            'nip'          => $request->nip,
            'nuptk'        => $request->nuptk,
            'spesialisasi' => $request->spesialisasi,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function show(Guru $guru)
    {
        $guru->load('user');
        return view('admin.guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        $guru->load('user');
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'spesialisasi'=> 'nullable|string|max:255',
            'nip'         => 'nullable|string|unique:gurus,nip,' . $guru->id,
        ]);

        $guru->user->update(['name' => $request->name]);
        if ($request->password) {
            $guru->user->update(['password' => Hash::make($request->password)]);
        }
        $guru->update([
            'nip'          => $request->nip,
            'nuptk'        => $request->nuptk,
            'spesialisasi' => $request->spesialisasi,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        $guru->user->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Guru dihapus.');
    }
}

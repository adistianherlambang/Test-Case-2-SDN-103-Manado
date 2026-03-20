<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with('author:id,name')->latest();
        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }
        return view('admin.berita.index', ['beritas' => $query->paginate(12)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required',
            'image'  => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('berita', 'public');
        }

        Berita::create([
            'judul'        => $validated['judul'],
            'slug'         => Str::slug($validated['judul']) . '-' . time(),
            'konten'       => $validated['konten'],
            'image'        => $imagePath,
            'author_id'    => Auth::id(),
            'published_at' => $request->published ? now() : null,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required',
            'image'  => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('berita', 'public');
        }

        $berita->update([
            'judul'        => $validated['judul'],
            'slug'         => Str::slug($validated['judul']) . '-' . $berita->id,
            'konten'       => $validated['konten'],
            'image'        => $validated['image'] ?? $berita->image,
            'published_at' => $request->published ? ($berita->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $berita->delete();
        return redirect()->route('admin.berita.index')->with('success', 'Berita dihapus.');
    }

    public function show(Berita $berita)
    {
        return view('admin.berita.show', compact('berita'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KalenderAkademik;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function index()
    {
        $kalenders = KalenderAkademik::orderBy('tanggal_mulai')->paginate(20);
        return view('admin.kalender.index', compact('kalenders'));
    }

    public function create()
    {
        return view('admin.kalender.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan'  => 'required|string|max:255',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'required|date|after_or_equal:tanggal_mulai',
        ]);

        KalenderAkademik::create($request->only('nama_kegiatan', 'tanggal_mulai', 'tanggal_selesai'));

        return redirect()->route('admin.kalender.index')->with('success', 'Kegiatan kalender ditambahkan.');
    }

    public function edit(KalenderAkademik $kalender)
    {
        return view('admin.kalender.edit', compact('kalender'));
    }

    public function update(Request $request, KalenderAkademik $kalender)
    {
        $request->validate([
            'nama_kegiatan'  => 'required|string|max:255',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $kalender->update($request->only('nama_kegiatan', 'tanggal_mulai', 'tanggal_selesai'));

        return redirect()->route('admin.kalender.index')->with('success', 'Kegiatan kalender diperbarui.');
    }

    public function destroy(KalenderAkademik $kalender)
    {
        $kalender->delete();
        return redirect()->route('admin.kalender.index')->with('success', 'Kegiatan kalender dihapus.');
    }
}

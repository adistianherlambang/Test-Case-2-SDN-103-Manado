<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function siswa()
    {
        $orangTua = Auth::user()->orangTua;

        if (!$orangTua) {
            abort(403, 'Data orang tua tidak ditemukan untuk akun ini. Hubungi administrator.');
        }

        $siswa = $orangTua->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan untuk akun orang tua ini. Hubungi administrator.');
        }

        return $siswa->load(['kelas', 'user']);
    }


    public function index()
    {
        $siswa = $this->siswa();
        $nilaiRekap = Nilai::where('siswa_id', $siswa->id)->with('mapel')->get();
        $presensiStats = Presensi::where('siswa_id', $siswa->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('ortu.dashboard', compact('siswa', 'nilaiRekap', 'presensiStats'));
    }

    public function nilai()
    {
        $siswa  = $this->siswa();
        $nilais = Nilai::where('siswa_id', $siswa->id)->with('mapel')->get()->groupBy('mapel.nama');
        return view('ortu.nilai', compact('siswa', 'nilais'));
    }

    public function presensi()
    {
        $siswa     = $this->siswa();
        $presensis = Presensi::where('siswa_id', $siswa->id)
            ->with('jadwal.mapel')->orderByDesc('tanggal')->paginate(20);
        return view('ortu.presensi', compact('siswa', 'presensis'));
    }

    public function pengumuman()
    {
        $pengumuman = Pengumuman::where('target_role', 'all')
            ->orWhere('target_role', 'orang_tua')
            ->latest()->paginate(10);
        return view('ortu.pengumuman', compact('pengumuman'));
    }
}

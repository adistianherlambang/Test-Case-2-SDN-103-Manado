<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_siswa'   => Siswa::count(),
            'total_guru'    => Guru::count(),
            'total_kelas'   => Kelas::count(),
            'total_user'    => User::count(),
        ];

        // Chart data: siswa per kelas
        $distribusiSiswa = Kelas::withCount('siswas')
            ->get()
            ->map(fn($k) => ['kelas' => $k->nama, 'total' => $k->siswas_count]);

        // Chart data: presensi bulan ini
        $presensiChart = Presensi::selectRaw('status, COUNT(*) as total')
            ->whereMonth('tanggal', now()->month)
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact('stats', 'distribusiSiswa', 'presensiChart'));
    }
}

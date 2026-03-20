<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Guru;
use App\Models\KalenderAkademik;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function berita(Request $request)
    {
        $query = Berita::with('author:id,name')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                      ->orWhere('konten', 'like', "%{$q}%");
            });
        }

        return response()->json($query->paginate(9));
    }

    public function beritaDetail($slug)
    {
        $berita = Berita::with('author:id,name')
            ->where('slug', $slug)
            ->whereNotNull('published_at')
            ->firstOrFail();

        return response()->json($berita);
    }

    public function pengumuman(Request $request)
    {
        $query = Pengumuman::where('target_role', 'all')
            ->orWhere('target_role', 'public')
            ->orderByDesc('created_at');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($q2) use ($q) {
                $q2->where('judul', 'like', "%{$q}%")
                   ->orWhere('konten', 'like', "%{$q}%");
            });
        }

        return response()->json($query->paginate(10));
    }

    public function guru(Request $request)
    {
        $guru = Guru::with('user:id,name')
            ->select('id', 'user_id', 'nip', 'spesialisasi')
            ->paginate(12);

        return response()->json($guru);
    }

    public function profilSekolah()
    {
        return response()->json([
            'nama'     => 'SDN 103 Manado',
            'alamat'   => 'Jl. Contoh No. 1, Manado, Sulawesi Utara',
            'telepon'  => '(0431) 000-000',
            'email'    => 'info@sdn103manado.sch.id',
            'visi'     => 'Terwujudnya peserta didik yang beriman, berakhlak mulia, berprestasi, berkarakter, dan berwawasan lingkungan.',
            'misi'     => [
                'Menyelenggarakan pembelajaran yang aktif, kreatif, efektif, dan menyenangkan.',
                'Menumbuhkan semangat berprestasi dan keunggulan warga sekolah.',
                'Membina keimanan dan ketakwaan peserta didik.',
                'Mengembangkan potensi peserta didik secara optimal.',
            ],
        ]);
    }

    public function kalender()
    {
        $kalender = KalenderAkademik::orderBy('tanggal_mulai')->get();
        return response()->json($kalender);
    }

    public function search(Request $request)
    {
        $q = $request->get('q', '');

        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $berita = Berita::where('judul', 'like', "%{$q}%")
            ->whereNotNull('published_at')
            ->limit(5)
            ->get(['judul', 'slug']);

        $pengumuman = Pengumuman::where('judul', 'like', "%{$q}%")
            ->limit(5)
            ->get(['id', 'judul']);

        return response()->json([
            'results' => [
                'berita'     => $berita,
                'pengumuman' => $pengumuman,
            ],
        ]);
    }
}

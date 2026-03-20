@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa')
@section('header', 'Dashboard Siswa')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ strtoupper(substr($siswa->user->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-xl font-bold text-gray-800">{{ $siswa->user->name }}</p>
                <p class="text-sm text-gray-500">NIS: {{ $siswa->nis }} &bull; {{ $siswa->kelas->nama ?? 'Belum ada kelas' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Jadwal', 'url' => route('siswa.jadwal'), 'emoji' => '📅'],
            ['label' => 'Materi', 'url' => route('siswa.materi'), 'emoji' => '📄'],
            ['label' => 'Tugas', 'url' => route('siswa.tugas'), 'emoji' => '📝'],
            ['label' => 'Nilai', 'url' => route('siswa.nilai'), 'emoji' => '⭐'],
        ] as $item)
        <a href="{{ $item['url'] }}" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center hover:shadow-md transition">
            <div class="text-3xl mb-2">{{ $item['emoji'] }}</div>
            <p class="text-sm font-medium text-gray-700">{{ $item['label'] }}</p>
        </a>
        @endforeach
    </div>

    @if($notifikasi->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-700 mb-3">📣 Pengumuman Terbaru</h3>
        <div class="space-y-2">
            @foreach($notifikasi as $n)
            <div class="px-4 py-3 bg-blue-50 rounded-lg border border-blue-100">
                <p class="text-sm font-medium text-blue-900">{{ $n->judul }}</p>
                <p class="text-xs text-blue-600 mt-0.5">{{ $n->created_at->diffForHumans() }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($nilaiRekap->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-700 mb-3">⭐ Rekap Nilai Terakhir</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-3 py-2">Mata Pelajaran</th>
                        <th class="text-left px-3 py-2">Jenis</th>
                        <th class="text-left px-3 py-2">Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($nilaiRekap->take(5) as $nilai)
                    <tr>
                        <td class="px-3 py-2">{{ $nilai->mapel->nama }}</td>
                        <td class="px-3 py-2 capitalize">{{ $nilai->jenis }}</td>
                        <td class="px-3 py-2 font-bold {{ $nilai->skor >= 75 ? 'text-green-600' : 'text-red-500' }}">{{ $nilai->skor }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Dashboard Guru')
@section('header', 'Dashboard Guru')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Jadwal Mengajar</p>
            <p class="text-3xl font-bold text-blue-600 mt-1">{{ $jadwals->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">sesi per minggu</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 col-span-2">
            <p class="text-sm font-semibold text-gray-700 mb-3">Notifikasi Terbaru</p>
            @forelse($notifikasi as $n)
                <div class="text-sm py-2 border-b border-gray-50 last:border-0">
                    <p class="font-medium text-gray-800">{{ $n->judul }}</p>
                    <p class="text-gray-400 text-xs">{{ $n->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-400">Tidak ada notifikasi.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-700 mb-4">Jadwal Mengajar Anda</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-3 py-2 font-semibold text-gray-600">Hari</th>
                        <th class="text-left px-3 py-2 font-semibold text-gray-600">Kelas</th>
                        <th class="text-left px-3 py-2 font-semibold text-gray-600">Mata Pelajaran</th>
                        <th class="text-left px-3 py-2 font-semibold text-gray-600">Jam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($jadwals as $j)
                    <tr>
                        <td class="px-3 py-2">{{ $j->hari }}</td>
                        <td class="px-3 py-2"><span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs">{{ $j->kelas->nama }}</span></td>
                        <td class="px-3 py-2">{{ $j->mapel->nama }}</td>
                        <td class="px-3 py-2 font-mono text-gray-500">{{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-3 py-4 text-center text-gray-400">Belum ada jadwal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Upload Materi', 'url' => route('guru.materi'), 'emoji' => '📄'],
            ['label' => 'Buat Tugas', 'url' => route('guru.tugas'), 'emoji' => '📝'],
            ['label' => 'Input Nilai', 'url' => route('guru.nilai'), 'emoji' => '⭐'],
            ['label' => 'Presensi', 'url' => route('guru.presensi'), 'emoji' => '✅'],
        ] as $item)
        <a href="{{ $item['url'] }}" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center hover:shadow-md transition">
            <div class="text-3xl mb-2">{{ $item['emoji'] }}</div>
            <p class="text-sm font-medium text-gray-700">{{ $item['label'] }}</p>
        </a>
        @endforeach
    </div>
</div>
@endsection

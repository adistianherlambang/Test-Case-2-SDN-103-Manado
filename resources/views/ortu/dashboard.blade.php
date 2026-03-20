@extends('layouts.dashboard')

@section('title', 'Monitoring Anak')
@section('header', 'Monitoring Perkembangan Anak')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-green-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ strtoupper(substr($siswa->user->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-xl font-bold text-gray-800">{{ $siswa->user->name }}</p>
                <p class="text-sm text-gray-500">NIS: {{ $siswa->nis }} &bull; {{ $siswa->kelas->nama ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Rekap Nilai -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-3">⭐ Rekap Nilai</h3>
            @if($nilaiRekap->isNotEmpty())
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-2 py-2">Mapel</th>
                        <th class="text-left px-2 py-2">Jenis</th>
                        <th class="text-left px-2 py-2">Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($nilaiRekap as $n)
                    <tr>
                        <td class="px-2 py-2">{{ $n->mapel->nama }}</td>
                        <td class="px-2 py-2 capitalize text-xs">{{ $n->jenis }}</td>
                        <td class="px-2 py-2 font-bold {{ $n->skor >= 75 ? 'text-green-600' : 'text-red-500' }}">{{ $n->skor }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="text-sm text-gray-400 text-center py-4">Belum ada nilai.</p>
            @endif
        </div>

        <!-- Statistik Kehadiran -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-3">✅ Statistik Kehadiran</h3>
            @if($presensiStats->isNotEmpty())
            <div class="space-y-3">
                @foreach(['hadir' => 'green', 'izin' => 'blue', 'sakit' => 'yellow', 'alfa' => 'red'] as $status => $color)
                @if(isset($presensiStats[$status]))
                <div class="flex items-center gap-3">
                    <span class="w-16 text-sm capitalize text-gray-600">{{ $status }}</span>
                    <div class="flex-1 bg-gray-100 rounded-full h-3">
                        <div class="bg-{{ $color }}-500 h-3 rounded-full" style="width: {{ ($presensiStats[$status] / $presensiStats->sum()) * 100 }}%"></div>
                    </div>
                    <span class="text-sm font-medium text-gray-700 w-8 text-right">{{ $presensiStats[$status] }}</span>
                </div>
                @endif
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 text-center py-4">Belum ada data kehadiran.</p>
            @endif
        </div>
    </div>
</div>
@endsection

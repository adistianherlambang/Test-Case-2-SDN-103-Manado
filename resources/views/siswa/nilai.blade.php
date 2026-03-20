@extends('layouts.dashboard')
@section('title', 'Nilai Saya')
@section('header', 'Rekap Nilai')

@section('content')
<div class="space-y-4">
    @forelse($nilais as $mapelNama => $nilaiGroup)
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-x-auto">
        <div class="px-5 py-3 bg-blue-50 border-b border-blue-100">
            <h3 class="font-semibold text-blue-800">{{ $mapelNama }}</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-2 text-gray-600 font-medium">Jenis Penilaian</th>
                    <th class="text-left px-4 py-2 text-gray-600 font-medium">Nilai</th>
                    <th class="text-left px-4 py-2 text-gray-600 font-medium">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($nilaiGroup as $n)
                <tr>
                    <td class="px-4 py-2 capitalize">{{ $n->jenis }}</td>
                    <td class="px-4 py-2">
                        <span class="font-bold text-lg {{ $n->skor >= 75 ? 'text-green-600' : 'text-red-500' }}">
                            {{ $n->skor }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-gray-500">{{ $n->keterangan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @empty
    <div class="bg-white rounded-xl border border-gray-100 p-8 text-center text-gray-400">Belum ada data nilai.</div>
    @endforelse
</div>
@endsection

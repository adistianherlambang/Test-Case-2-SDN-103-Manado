@extends('layouts.dashboard')
@section('title', 'Jadwal Mengajar')
@section('header', 'Jadwal Mengajar')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Hari</th>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Kelas</th>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Mata Pelajaran</th>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Jam</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($jadwals as $j)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $j->hari }}</td>
                <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs">{{ $j->kelas->nama }}</span></td>
                <td class="px-4 py-3">{{ $j->mapel->nama }}</td>
                <td class="px-4 py-3 font-mono text-gray-500">{{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada jadwal mengajar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

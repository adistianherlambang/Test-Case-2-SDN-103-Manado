@extends('layouts.dashboard')
@section('title', 'Presensi')
@section('header', 'Riwayat Presensi')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Mata Pelajaran</th>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                <th class="text-left px-4 py-3 font-semibold text-gray-600">Keterangan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($presensis as $p)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                <td class="px-4 py-3">{{ $p->jadwal->mapel->nama ?? '-' }}</td>
                <td class="px-4 py-3">
                    @php $colors = ['hadir'=>'green','izin'=>'blue','sakit'=>'yellow','alfa'=>'red']; $c = $colors[$p->status] ?? 'gray'; @endphp
                    <span class="px-2 py-0.5 bg-{{ $c }}-100 text-{{ $c }}-700 rounded-full text-xs font-medium capitalize">{{ $p->status }}</span>
                </td>
                <td class="px-4 py-3 text-gray-500">{{ $p->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada data presensi.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">{{ $presensis->links() }}</div>
</div>
@endsection

@extends('layouts.dashboard')
@section('title', 'Manajemen Nilai')
@section('header', 'Manajemen Nilai')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form method="GET" class="flex gap-2 flex-wrap">
            <select name="mapel_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
                <option value="">-- Semua Mapel --</option>
                @foreach($mapels as $m)
                    <option value="{{ $m->id }}" @selected(request('mapel_id') == $m->id)>{{ $m->nama }}</option>
                @endforeach
            </select>
            <select name="siswa_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
                <option value="">-- Semua Siswa --</option>
                @foreach($siswas as $s)
                    <option value="{{ $s->id }}" @selected(request('siswa_id') == $s->id)>{{ $s->user->name ?? '-' }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition w-full sm:w-auto"">Filter</button>
        </form>
        <a href="{{ route('admin.nilai.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Nilai</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Siswa</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Mapel</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Jenis</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Skor</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($nilais as $nilai)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $nilai->siswa->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $nilai->mapel->nama ?? '-' }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-xs">{{ $nilai->jenis }}</span></td>
                    <td class="px-4 py-3 font-bold {{ $nilai->skor >= 75 ? 'text-green-600' : 'text-red-600' }}">{{ $nilai->skor }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.nilai.edit', $nilai) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.nilai.destroy', $nilai) }}" onsubmit="return confirm('Hapus nilai ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data nilai.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $nilais->withQueryString()->links() }}</div>
    </div>
</div>
@endsection

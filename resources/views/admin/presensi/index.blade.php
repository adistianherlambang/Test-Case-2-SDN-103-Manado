@extends('layouts.dashboard')
@section('title', 'Presensi')
@section('header', 'Manajemen Presensi')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form method="GET" class="flex gap-2 flex-wrap">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
            <select name="kelas_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
                <option value="">-- Semua Kelas --</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition w-full sm:w-auto"">Filter</button>
        </form>
        <a href="{{ route('admin.presensi.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Siswa</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Kelas / Mapel</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($presensis as $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-500">{{ $p->tanggal }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $p->siswa->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $p->jadwal->kelas->nama ?? '-' }} / {{ $p->jadwal->mapel->nama ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @php $colors = ['hadir'=>'green','sakit'=>'yellow','izin'=>'blue','alpha'=>'red']; @endphp
                        <span class="px-2 py-0.5 bg-{{ $colors[$p->status] ?? 'gray' }}-100 text-{{ $colors[$p->status] ?? 'gray' }}-700 rounded-full text-xs capitalize">{{ $p->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.presensi.edit', $p) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.presensi.destroy', $p) }}" onsubmit="return confirm('Hapus presensi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data presensi.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $presensis->withQueryString()->links() }}</div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')
@section('title', 'Jadwal Pelajaran')
@section('header', 'Jadwal Pelajaran')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
            <select name="kelas_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
                <option value="">-- Semua Kelas --</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition w-full sm:w-auto"">Filter</button>
        </form>
        <a href="{{ route('admin.jadwal.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Jadwal</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Hari</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Kelas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Mapel</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Guru</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Jam</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($jadwals as $jadwal)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $jadwal->hari }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $jadwal->kelas->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $jadwal->mapel->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $jadwal->guru->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ substr($jadwal->jam_mulai,0,5) }} - {{ substr($jadwal->jam_selesai,0,5) }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.jadwal.destroy', $jadwal) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data jadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $jadwals->withQueryString()->links() }}</div>
    </div>
</div>
@endsection

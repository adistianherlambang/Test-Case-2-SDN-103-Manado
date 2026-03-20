@extends('layouts.dashboard')
@section('title', 'Kalender Akademik')
@section('header', 'Kalender Akademik')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('admin.kalender.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Kegiatan</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Kegiatan</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal Mulai</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal Selesai</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Durasi</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($kalenders as $k)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $k->nama_kegiatan }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $k->tanggal_mulai->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $k->tanggal_selesai->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-gray-500">
                        {{ $k->tanggal_mulai->diffInDays($k->tanggal_selesai) + 1 }} Hari
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.kalender.edit', $k) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.kalender.destroy', $k) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada kegiatan/agenda.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $kalenders->links() }}</div>
    </div>
</div>
@endsection

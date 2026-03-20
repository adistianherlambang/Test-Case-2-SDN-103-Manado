@extends('layouts.dashboard')
@section('title', 'Mata Pelajaran')
@section('header', 'Mata Pelajaran')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('admin.mapel.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Mapel</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">#</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Nama Mapel</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Kode</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($mapels as $i => $mapel)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-400">{{ $mapels->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $mapel->nama }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-xs font-mono">{{ $mapel->kode }}</span></td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.mapel.edit', $mapel) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.mapel.destroy', $mapel) }}" onsubmit="return confirm('Hapus mapel ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada mata pelajaran.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $mapels->links() }}</div>
    </div>
</div>
@endsection

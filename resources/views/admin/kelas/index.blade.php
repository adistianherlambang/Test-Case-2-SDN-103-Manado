@extends('layouts.dashboard')
@section('title', 'Manajemen Kelas')
@section('header', 'Manajemen Kelas')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('admin.kelas.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Kelas</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">#</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Nama Kelas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Wali Kelas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Jumlah Siswa</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($kelas as $i => $k)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-400">{{ $kelas->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $k->nama }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $k->waliKelas->name ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">{{ $k->siswas_count }} siswa</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.kelas.edit', $k) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.kelas.destroy', $k) }}" onsubmit="return confirm('Hapus kelas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $kelas->links() }}</div>
    </div>
</div>
@endsection

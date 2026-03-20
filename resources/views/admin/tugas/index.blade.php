@extends('layouts.dashboard')
@section('title', 'Tugas')
@section('header', 'Manajemen Tugas')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('admin.tugas.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Tugas</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Judul Tugas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Materi</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Kelas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Deadline</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($tugas as $t)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $t->judul }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $t->materi->judul ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $t->materi->kelas->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">
                        <span class="{{ $t->deadline && $t->deadline->isPast() ? 'text-red-600' : 'text-gray-500' }}">
                            {{ $t->deadline ? $t->deadline->format('d M Y') : '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.tugas.edit', $t) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.tugas.destroy', $t) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada tugas.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $tugas->links() }}</div>
    </div>
</div>
@endsection

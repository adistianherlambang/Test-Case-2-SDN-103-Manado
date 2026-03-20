@extends('layouts.dashboard')
@section('title', 'Manajemen Guru')
@section('header', 'Manajemen Guru')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIP..."
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition w-full sm:w-auto"">Cari</button>
            @if(request('q'))
                <a href="{{ route('admin.guru.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 transition">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.guru.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Guru</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">#</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Nama</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Email</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">NIP</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Spesialisasi</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($gurus as $i => $guru)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-400">{{ $gurus->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $guru->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $guru->user->email ?? '-' }}</td>
                    <td class="px-4 py-3 font-mono text-gray-500 text-xs">{{ $guru->nip ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $guru->spesialisasi ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.guru.edit', $guru) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.guru.destroy', $guru) }}" onsubmit="return confirm('Hapus guru ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data guru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $gurus->withQueryString()->links() }}</div>
    </div>
</div>
@endsection

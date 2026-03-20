@extends('layouts.dashboard')

@section('title', 'Manajemen Siswa')
@section('header', 'Manajemen Siswa')

@section('content')
<div class="space-y-4">
    {{-- Search & Filter Bar --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-48">
                <label class="text-xs font-medium text-gray-500 mb-1 block">Cari Siswa</label>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Nama atau NIS..."
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="min-w-40">
                <label class="text-xs font-medium text-gray-500 mb-1 block">Filter Kelas</label>
                <select name="kelas_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition w-full sm:w-auto"">Cari</button>
            <a href="{{ route('admin.siswa.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center"">+ Tambah Siswa</a>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">#</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Nama</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">NIS</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Kelas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Email</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($siswas as $i => $siswa)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-400">{{ $siswas->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $siswa->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 font-mono text-gray-600">{{ $siswa->nis }}</td>
                    <td class="px-4 py-3">
                        @if($siswa->kelas)
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">{{ $siswa->kelas->nama }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $siswa->user->email ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.siswa.show', $siswa) }}" class="text-xs px-2 py-1 bg-gray-100 hover:bg-gray-200 rounded">Lihat</a>
                            <a href="{{ route('admin.siswa.edit', $siswa) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.siswa.destroy', $siswa) }}"
                                  onsubmit="return confirm('Hapus siswa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data siswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-4 py-3 border-t border-gray-100">
            {{ $siswas->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection

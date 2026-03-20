@extends('layouts.dashboard')
@section('title', 'Manajemen Berita')
@section('header', 'Manajemen Berita')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition w-full sm:w-auto">Cari</button>
        </form>
        <a href="{{ route('admin.berita.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition w-full md:w-auto text-center">+ Tulis Berita</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Judul</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Penulis</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($beritas as $b)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800 line-clamp-2" title="{{ $b->judul }}">{{ $b->judul }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $b->author->name ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @if($b->published_at && $b->published_at <= now())
                            <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs">Published</span>
                        @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded-full text-xs">Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $b->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.berita.edit', $b) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>
                            <form method="POST" action="{{ route('admin.berita.destroy', $b) }}" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $beritas->withQueryString()->links() }}</div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')
@section('title', 'Daftar Pengaduan')
@section('header', 'Manajemen Pengaduan')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
            <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
                <option value="">-- Semua Status --</option>
                <option value="pending" @selected(request('status') == 'pending')>Pending</option>
                <option value="diproses" @selected(request('status') == 'diproses')>Diproses</option>
                <option value="selesai" @selected(request('status') == 'selesai')>Selesai</option>
                <option value="ditolak" @selected(request('status') == 'ditolak')>Ditolak</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition w-full sm:w-auto"">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Pelapor</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Judul</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Terdaftar</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($pengaduans as $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $p->user->name ?? 'Anonim' }}</p>
                        <p class="text-xs text-gray-500">{{ $p->user ? str_replace('_', ' ', $p->user->role) : '' }}</p>
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $p->judul }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $p->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3">
                        @php
                            $colors = ['pending'=>'yellow', 'diproses'=>'blue', 'selesai'=>'green', 'ditolak'=>'red'];
                            $color = $colors[$p->status] ?? 'gray';
                        @endphp
                        <span class="px-2 py-0.5 bg-{{$color}}-100 text-{{$color}}-700 rounded-full text-xs capitalize">{{ $p->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.pengaduan.edit', $p) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Detail & Update Status</a>
                            <form method="POST" action="{{ route('admin.pengaduan.destroy', $p) }}" onsubmit="return confirm('Hapus pengaduan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada pengaduan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $pengaduans->withQueryString()->links() }}</div>
    </div>
</div>
@endsection

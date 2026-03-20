@extends('layouts.dashboard')
@section('title', 'Materi Pelajaran')
@section('header', 'Manajemen Materi')

@section('content')
<div class="space-y-4">
    {{-- Upload Form --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">📤 Upload Materi Baru</h3>
        <form method="POST" action="{{ route('guru.materi.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Materi *</label>
                <input type="text" name="judul" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran *</label>
                <select name="mapel_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($jadwals->pluck('mapel')->unique('id') as $mapel)
                        <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelas *</label>
                <select name="kelas_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($jadwals->pluck('kelas')->unique('id') as $kelas)
                        <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">File (opsional)</label>
                <input type="file" name="file" class="w-full text-sm file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">Upload Materi</button>
            </div>
        </form>
    </div>

    {{-- Daftar Materi --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-x-auto">
        <div class="px-5 py-3 border-b border-gray-100 font-semibold text-gray-700">Materi yang Sudah Diupload</div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-2 text-gray-600 font-medium">Judul</th>
                    <th class="text-left px-4 py-2 text-gray-600 font-medium">Kelas</th>
                    <th class="text-left px-4 py-2 text-gray-600 font-medium">Mapel</th>
                    <th class="text-left px-4 py-2 text-gray-600 font-medium">File</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($materis as $m)
                <tr>
                    <td class="px-4 py-2">{{ $m->judul }}</td>
                    <td class="px-4 py-2 text-xs"><span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded">{{ $m->kelas->nama ?? '-' }}</span></td>
                    <td class="px-4 py-2">{{ $m->mapel->nama ?? '-' }}</td>
                    <td class="px-4 py-2">
                        @if($m->file_path)
                            <a href="{{ Storage::url($m->file_path) }}" target="_blank" class="text-blue-600 hover:underline text-xs">📥 Unduh</a>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada materi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

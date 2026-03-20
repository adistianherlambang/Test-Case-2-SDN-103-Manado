@extends('layouts.dashboard')
@section('title', 'Tugas')
@section('header', 'Manajemen Tugas')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">📝 Buat Tugas Baru</h3>
        <form method="POST" action="{{ route('guru.tugas.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Tugas *</label>
                <input type="text" name="judul" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Materi Terkait *</label>
                <select name="materi_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Materi --</option>
                    @foreach($materis as $m)
                        <option value="{{ $m->id }}">{{ $m->judul }} ({{ $m->kelas->nama ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deadline</label>
                <input type="datetime-local" name="deadline" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Tugas</label>
                <textarea name="deskripsi" rows="3" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">Buat Tugas</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 font-semibold text-gray-700">Daftar Tugas</div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-2 text-gray-600">Judul</th>
                    <th class="text-left px-4 py-2 text-gray-600">Deadline</th>
                    <th class="text-left px-4 py-2 text-gray-600">Pengumpulan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($tugas as $t)
                <tr>
                    <td class="px-4 py-2 font-medium">{{ $t->judul }}</td>
                    <td class="px-4 py-2 text-gray-500">{{ $t->deadline ? \Carbon\Carbon::parse($t->deadline)->format('d M Y H:i') : 'Tanpa batas' }}</td>
                    <td class="px-4 py-2"><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">{{ $t->pengumpulanTugas->count() }} file</span></td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-4 py-6 text-center text-gray-400">Belum ada tugas dibuat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

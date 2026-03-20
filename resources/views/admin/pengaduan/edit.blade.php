@extends('layouts.dashboard')
@section('title', 'Detail Pengaduan')
@section('header', 'Detail Pengaduan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 line-clamp-none">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-800">{{ $pengaduan->judul }}</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Dilaporkan oleh: <span class="font-medium text-gray-700">{{ $pengaduan->user->name ?? 'Anonim' }}</span> 
                    pada {{ $pengaduan->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            
            <div class="p-4 bg-gray-50 rounded-lg text-sm text-gray-700 whitespace-pre-wrap">{{ $pengaduan->deskripsi }}</div>

            @if($pengaduan->lampiran)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm font-medium text-gray-700 mb-2">Lampiran Bukti:</p>
                    <a href="{{ asset('storage/' . $pengaduan->lampiran) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 text-sm rounded-lg hover:bg-blue-100">
                        📎 Lihat Lampiran
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="md:col-span-1">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 sticky top-6">
            <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Update Status & Tanggapan</h3>
            <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan) }}">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Pengaduan <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="pending" @selected(old('status', $pengaduan->status) == 'pending')>Pending</option>
                            <option value="diproses" @selected(old('status', $pengaduan->status) == 'diproses')>Sedang Diproses</option>
                            <option value="selesai" @selected(old('status', $pengaduan->status) == 'selesai')>Selesai Ditangani</option>
                            <option value="ditolak" @selected(old('status', $pengaduan->status) == 'ditolak')>Ditolak / Invalid</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggapan Admin (Opsional)</label>
                        <textarea name="tanggapan" rows="4" placeholder="Tulis tanggapan untuk pelapor..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                    </div>
                </div>
                <div class="mt-6 space-y-2">
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">Update Status</button>
                    <a href="{{ route('admin.pengaduan.index') }}" class="w-full inline-block text-center px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

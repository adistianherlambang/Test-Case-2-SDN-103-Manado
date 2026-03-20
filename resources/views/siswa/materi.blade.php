@extends('layouts.dashboard')
@section('title', 'Materi Pelajaran')
@section('header', 'Materi Pelajaran')

@section('content')
<div class="space-y-3">
    @forelse($materis as $m)
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded-full">{{ $m->mapel->nama ?? '-' }}</span>
                    <span class="text-xs text-gray-400">{{ $m->created_at->format('d M Y') }}</span>
                </div>
                <h3 class="font-semibold text-gray-800">{{ $m->judul }}</h3>
                @if($m->deskripsi)
                    <p class="text-sm text-gray-500 mt-1">{{ $m->deskripsi }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-1">Oleh: {{ $m->guru->user->name ?? '-' }}</p>
            </div>
            @if($m->file_path)
            <a href="{{ Storage::url($m->file_path) }}" target="_blank"
               class="flex-shrink-0 px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition">
                📥 Unduh
            </a>
            @endif
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl border border-gray-100 p-8 text-center text-gray-400">Belum ada materi.</div>
    @endforelse
    <div>{{ $materis->links() }}</div>
</div>
@endsection

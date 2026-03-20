@extends('layouts.dashboard')
@section('title', 'Pengumuman')
@section('header', 'Pengumuman Sekolah')

@section('content')
<div class="space-y-3">
    @forelse($pengumuman as $p)
    <div class="bg-white rounded-xl border-l-4 border-green-400 border border-gray-100 shadow-sm px-5 py-4">
        <h3 class="font-semibold text-gray-800">{{ $p->judul }}</h3>
        <p class="text-sm text-gray-600 mt-1">{{ $p->konten }}</p>
        <p class="text-xs text-gray-400 mt-2">{{ $p->created_at->format('d M Y') }}</p>
    </div>
    @empty
    <div class="bg-white rounded-xl border border-gray-100 p-8 text-center text-gray-400">Belum ada pengumuman.</div>
    @endforelse
    <div>{{ $pengumuman->links() }}</div>
</div>
@endsection

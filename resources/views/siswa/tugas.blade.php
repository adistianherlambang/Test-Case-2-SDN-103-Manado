@extends('layouts.dashboard')
@section('title', 'Tugas')
@section('header', 'Daftar Tugas')

@section('content')
<div class="space-y-3">
    @forelse($tugas as $t)
    @php $kumpul = $t->pengumpulanTugas->first(); @endphp
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 bg-purple-100 text-purple-700 text-xs rounded-full">{{ $t->materi->mapel->nama ?? '-' }}</span>
                    @if($t->deadline)
                        <span class="text-xs {{ now()->gt($t->deadline) && !$kumpul ? 'text-red-500 font-semibold' : 'text-gray-400' }}">
                            Deadline: {{ \Carbon\Carbon::parse($t->deadline)->format('d M Y H:i') }}
                        </span>
                    @endif
                </div>
                <h3 class="font-semibold text-gray-800">{{ $t->judul }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $t->deskripsi }}</p>
            </div>
            <div class="flex-shrink-0 text-right">
                @if($kumpul)
                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-lg">✅ Sudah Dikumpul</span>
                @else
                    <form method="POST" action="{{ route('siswa.kumpul-tugas', $t) }}" enctype="multipart/form-data"
                          class="flex flex-col gap-1 items-end">
                        @csrf
                        <input type="file" name="file" required
                               class="text-xs file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700">
                        <button type="submit" class="px-3 py-1 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700 transition">
                            Kumpulkan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl border border-gray-100 p-8 text-center text-gray-400">Belum ada tugas.</div>
    @endforelse
    <div>{{ $tugas->links() }}</div>
</div>
@endsection

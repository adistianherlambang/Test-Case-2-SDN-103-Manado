@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-2xl">👥</div>
            <div>
                <p class="text-sm text-gray-500">Total Siswa</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_siswa'] }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center text-2xl">👨‍🏫</div>
            <div>
                <p class="text-sm text-gray-500">Total Guru</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_guru'] }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center text-2xl">🏫</div>
            <div>
                <p class="text-sm text-gray-500">Total Kelas</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_kelas'] }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center text-2xl">👤</div>
            <div>
                <p class="text-sm text-gray-500">Total User</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_user'] }}</p>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Distribusi Siswa per Kelas --}}
        @if($distribusiSiswa->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-4">📊 Distribusi Siswa per Kelas</h3>
            <canvas id="chartSiswa" height="250"></canvas>
        </div>
        @endif

        {{-- Presensi Bulan Ini --}}
        @if($presensiChart->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-4">✅ Statistik Presensi Bulan Ini</h3>
            <canvas id="chartPresensi" height="250"></canvas>
        </div>
        @endif
    </div>

    {{-- Quick Links --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-base font-semibold text-gray-700 mb-4">⚡ Akses Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach([
                ['label' => 'Tambah Siswa', 'url' => route('admin.siswa.create'), 'color' => 'blue'],
                ['label' => 'Tambah Berita', 'url' => route('admin.berita.create'), 'color' => 'green'],
                ['label' => 'Jadwal', 'url' => route('admin.jadwal.index'), 'color' => 'yellow'],
                ['label' => 'Pengaduan', 'url' => route('admin.pengaduan.index'), 'color' => 'red'],
            ] as $link)
            <a href="{{ $link['url'] }}"
               class="flex items-center justify-center text-sm font-medium rounded-lg py-3 px-4 border-2 border-{{ $link['color'] }}-200 bg-{{ $link['color'] }}-50 text-{{ $link['color'] }}-700 hover:bg-{{ $link['color'] }}-100 transition">
                {{ $link['label'] }}
            </a>
            @endforeach
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const kelasLabels = @json($distribusiSiswa->pluck('kelas'));
const kelasData   = @json($distribusiSiswa->pluck('total'));

@if($distribusiSiswa->isNotEmpty())
new Chart(document.getElementById('chartSiswa'), {
    type: 'bar',
    data: {
        labels: kelasLabels,
        datasets: [{
            label: 'Jumlah Siswa',
            data: kelasData,
            backgroundColor: 'rgba(59, 130, 246, 0.7)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
@endif

const presensiData   = @json($presensiChart);
const presensiLabels = Object.keys(presensiData);
const presensiValues = Object.values(presensiData);

@if($presensiChart->isNotEmpty())
new Chart(document.getElementById('chartPresensi'), {
    type: 'doughnut',
    data: {
        labels: presensiLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
        datasets: [{
            data: presensiValues,
            backgroundColor: ['#22c55e','#3b82f6','#f59e0b','#ef4444'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
@endif
</script>
@endpush

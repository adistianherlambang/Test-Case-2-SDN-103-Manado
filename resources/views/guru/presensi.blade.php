@extends('layouts.dashboard')
@section('title', 'Presensi Siswa')
@section('header', 'Catat Presensi Siswa')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <form method="GET" class="flex gap-3 flex-wrap items-end">
            <div>
                <label class="text-xs font-medium text-gray-500 mb-1 block">Kelas</label>
                <select name="kelas_id" onchange="this.form.submit()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($jadwals->pluck('kelas')->unique('id') as $kelas)
                        <option value="{{ $kelas->id }}" @selected(request('kelas_id') == $kelas->id)>{{ $kelas->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500 mb-1 block">Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal', today()->format('Y-m-d')) }}"
                       class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-lg hover:bg-gray-800 transition">Tampilkan</button>
        </form>
    </div>

    @if($siswas->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <form method="POST" action="{{ route('guru.presensi.store') }}">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
            <input type="hidden" name="tanggal" value="{{ request('tanggal', today()->format('Y-m-d')) }}">
            <input type="hidden" name="jadwal_id" value="{{ $jadwals->where('kelas_id', request('kelas_id'))->first()->id ?? '' }}">
            <table class="w-full text-sm mb-4">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-3 py-2 text-gray-600">Siswa</th>
                        <th class="text-left px-3 py-2 text-gray-600">Status</th>
                        <th class="text-left px-3 py-2 text-gray-600">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($siswas as $i => $siswa)
                    <tr>
                        <td class="px-3 py-2">
                            <input type="hidden" name="presensi[{{ $i }}][siswa_id]" value="{{ $siswa->id }}">
                            {{ $siswa->user->name }}
                        </td>
                        <td class="px-3 py-2">
                            <select name="presensi[{{ $i }}][status]" class="border border-gray-200 rounded-lg px-2 py-1 text-xs">
                                @foreach(['hadir','izin','sakit','alfa'] as $s)
                                    <option value="{{ $s }}" class="capitalize">{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-3 py-2">
                            <input type="text" name="presensi[{{ $i }}][keterangan]" placeholder="Opsional"
                                   class="border border-gray-200 rounded-lg px-2 py-1 text-xs w-full">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">Simpan Presensi</button>
        </form>
    </div>
    @elseif(request('kelas_id'))
    <div class="bg-white rounded-xl border border-gray-100 p-8 text-center text-gray-400">Tidak ada siswa di kelas ini.</div>
    @endif
</div>
@endsection

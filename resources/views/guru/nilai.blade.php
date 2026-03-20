@extends('layouts.dashboard')
@section('title', 'Input Nilai')
@section('header', 'Input Nilai Siswa')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <form method="GET" class="flex gap-3 flex-wrap items-end mb-0">
            <div class="min-w-40">
                <label class="text-xs font-medium text-gray-500 mb-1 block">Pilih Kelas</label>
                <select name="kelas_id" onchange="this.form.submit()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($jadwals->pluck('kelas')->unique('id') as $kelas)
                        <option value="{{ $kelas->id }}" @selected(request('kelas_id') == $kelas->id)>{{ $kelas->nama }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    @if($siswas->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">Input Nilai</h3>
        <form method="POST" action="{{ route('guru.nilai.store') }}">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
            <table class="w-full text-sm mb-4">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-3 py-2 text-gray-600">Siswa</th>
                        <th class="text-left px-3 py-2 text-gray-600">Mapel</th>
                        <th class="text-left px-3 py-2 text-gray-600">Jenis</th>
                        <th class="text-left px-3 py-2 text-gray-600">Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($siswas as $i => $siswa)
                    <tr>
                        <td class="px-3 py-2">{{ $siswa->user->name }}</td>
                        <td class="px-3 py-2">
                            <input type="hidden" name="nilai[{{ $i }}][siswa_id]" value="{{ $siswa->id }}">
                            <select name="nilai[{{ $i }}][mapel_id]" class="border border-gray-200 rounded-lg px-2 py-1 text-xs w-full">
                                @foreach($jadwals->pluck('mapel')->unique('id') as $mapel)
                                    <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-3 py-2">
                            <select name="nilai[{{ $i }}][jenis]" class="border border-gray-200 rounded-lg px-2 py-1 text-xs">
                                <option value="tugas">Tugas</option>
                                <option value="ulangan">Ulangan</option>
                                <option value="uts">UTS</option>
                                <option value="uas">UAS</option>
                            </select>
                        </td>
                        <td class="px-3 py-2">
                            <input type="number" name="nilai[{{ $i }}][skor]" min="0" max="100" required
                                   class="w-20 border border-gray-200 rounded-lg px-2 py-1 text-xs text-center">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">Simpan Nilai</button>
        </form>
    </div>
    @elseif(request('kelas_id'))
    <div class="bg-white rounded-xl border border-gray-100 p-8 text-center text-gray-400">Tidak ada siswa di kelas ini.</div>
    @endif
</div>
@endsection

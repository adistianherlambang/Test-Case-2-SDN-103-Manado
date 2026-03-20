@extends('layouts.dashboard')
@section('title', 'Tulis Berita')
@section('header', 'Tulis Berita')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Berita <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Sampul <span class="text-gray-400 text-xs">(Maks 2MB, jpg/png)</span></label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konten Berita <span class="text-red-500">*</span></label>
                    <textarea name="konten" rows="12" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">{{ old('konten') }}</textarea>
                </div>
                <div class="flex items-center gap-2 mt-2">
                    <input type="checkbox" name="published" id="published" value="1" @checked(old('published', true)) class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <label for="published" class="text-sm text-gray-700">Langsung Publikasikan (jika tidak dicentang, akan disimpan sebagai Draft)</label>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">Simpan Berita</button>
                <a href="{{ route('admin.berita.index') }}" class="px-5 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

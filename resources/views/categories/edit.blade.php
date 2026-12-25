@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Ubah Kategori</h2>
            <a href="{{ route('master.categories.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800">← Kembali</a>
        </div>

        <form action="{{ route('master.categories.update', $category) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name"
                       class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="Contoh: Beras, Minyak, Gula"
                       value="{{ old('name', $category->name) }}" required>
                @if ($errors->has('name'))
                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('name') }}</p>
                @endif
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                    Deskripsi
                </label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                          placeholder="Deskripsi singkat tentang kategori ini">{{ old('description', $category->description) }}</textarea>
                @if ($errors->has('description'))
                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('description') }}</p>
                @endif
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('master.categories.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

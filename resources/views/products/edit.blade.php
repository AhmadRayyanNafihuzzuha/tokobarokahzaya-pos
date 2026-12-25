@extends('layouts.app')

@section('title', 'Ubah Produk')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Ubah Produk</h2>
            <a href="{{ route('master.products.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800">← Kembali</a>
        </div>

        <form action="{{ route('master.products.update', $product) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" id="category_id"
                            class="w-full px-4 py-2 border {{ $errors->has('category_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                            required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('category_id'))
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('category_id') }}</p>
                    @endif
                </div>

                <div>
                    <label for="base_unit_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Satuan Dasar <span class="text-red-500">*</span>
                    </label>
                    <select name="base_unit_id" id="base_unit_id"
                            class="w-full px-4 py-2 border {{ $errors->has('base_unit_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                            required>
                        <option value="">Pilih satuan</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('base_unit_id', $product->base_unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->symbol }})
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('base_unit_id'))
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('base_unit_id') }}</p>
                    @endif
                </div>

                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                           class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           value="{{ old('name', $product->name) }}" required>
                    @if ($errors->has('name'))
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('name') }}</p>
                    @endif
                </div>

                <div>
                    <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">
                        SKU <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="sku" id="sku"
                           class="w-full px-4 py-2 border {{ $errors->has('sku') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           value="{{ old('sku', $product->sku) }}" required>
                    @if ($errors->has('sku'))
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('sku') }}</p>
                    @endif
                </div>

                <div>
                    <label for="barcode" class="block text-sm font-medium text-gray-700 mb-1">
                        Barcode
                    </label>
                    <input type="text" name="barcode" id="barcode"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           value="{{ old('barcode', $product->barcode) }}">
                    @if ($errors->has('barcode'))
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('barcode') }}</p>
                    @endif
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi
                    </label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900 mb-3 uppercase tracking-wider">Harga &amp; Stok</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-1">
                            Harga Beli <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="cost_price" id="cost_price" step="0.01" min="0"
                               class="w-full px-4 py-2 border {{ $errors->has('cost_price') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               value="{{ old('cost_price', $product->cost_price) }}" required>
                        @if ($errors->has('cost_price'))
                            <p class="mt-1 text-sm text-red-600">{{ $errors->first('cost_price') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="selling_price" class="block text-sm font-medium text-gray-700 mb-1">
                            Harga Jual <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="selling_price" id="selling_price" step="0.01" min="0"
                               class="w-full px-4 py-2 border {{ $errors->has('selling_price') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               value="{{ old('selling_price', $product->selling_price) }}" required>
                        @if ($errors->has('selling_price'))
                            <p class="mt-1 text-sm text-red-600">{{ $errors->first('selling_price') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">
                            Stok Saat Ini
                        </label>
                        <input type="number" name="stock" id="stock" step="0.001" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               value="{{ old('stock', $product->stock) }}">
                    </div>

                    <div>
                        <label for="minimum_stock" class="block text-sm font-medium text-gray-700 mb-1">
                            Stok Minimum
                        </label>
                        <input type="number" name="minimum_stock" id="minimum_stock" step="0.001" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               value="{{ old('minimum_stock', $product->minimum_stock) }}">
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active"
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                           {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="ml-2 text-sm text-gray-600">
                        Produk aktif (dapat dijual)
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('master.products.index') }}"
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

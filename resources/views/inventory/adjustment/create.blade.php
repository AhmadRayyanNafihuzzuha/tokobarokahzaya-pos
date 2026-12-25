@extends('layouts.app')

@section('title', 'Penyesuaian Stok')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Penyesuaian Stok</h2>
            <a href="{{ route('inventory.movements.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800">← Kembali ke Histori</a>
        </div>

        @if ($errors->has('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ $errors->first('error') }}
            </div>
        @endif

        <form action="{{ route('inventory.adjustment.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Produk <span class="text-red-500">*</span>
                </label>
                <select name="product_id" id="product_id"
                        class="w-full px-4 py-2 border {{ $errors->has('product_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                        required>
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} (SKU: {{ $product->sku }}) - Stok: {{ number_format($product->stock, 3) }}
                        </option>
                    @endforeach
                </select>
                @if ($errors->has('product_id'))
                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('product_id') }}</p>
                @endif
            </div>

            <div>
                <label for="new_stock" class="block text-sm font-medium text-gray-700 mb-1">
                    Stok Baru (Akhir) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="new_stock" id="new_stock" step="0.001" min="0"
                       class="w-full px-4 py-2 border {{ $errors->has('new_stock') ? 'border-red-500' : 'border-gray-300' }} rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="Masukkan stok akhir"
                       value="{{ old('new_stock') }}" required>
                <p class="mt-1 text-xs text-gray-500">Masukkan jumlah stok akhir yang diinginkan. Sistem akan otomatis menghitung selisih.</p>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                    Catatan
                </label>
                <textarea name="notes" id="notes" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                          placeholder="Alasan penyesuaian stok">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('inventory.movements.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Simpan Penyesuaian
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

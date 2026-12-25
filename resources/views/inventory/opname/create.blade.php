@extends('layouts.app')

@section('title', 'Stok Opname Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Stok Opname Baru</h2>
            <a href="{{ route('inventory.opname.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800">← Kembali</a>
        </div>

        @if ($errors->has('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ $errors->first('error') }}
            </div>
        @endif

        <form action="{{ route('inventory.opname.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="opname_date" class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Opname <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" name="opname_date" id="opname_date"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       value="{{ old('opname_date', now()->format('Y-m-d\H:i')) }}" required>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                    Catatan
                </label>
                <textarea name="notes" id="notes" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                          placeholder="Catatan mengenai stok opname">{{ old('notes') }}</textarea>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900 mb-3 uppercase tracking-wider">Daftar Produk</h3>
                <p class="text-xs text-gray-500 mb-3">Masukkan stok fisik yang terhitung untuk setiap produk.</p>

                <div id="opname-items" class="space-y-3">
                    @foreach ($products as $index => $product)
                        <div class="item-row border border-gray-200 rounded-lg p-4 bg-white">
                            <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                            <div class="flex flex-col md:flex-row gap-4 items-end">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ $product->name }}
                                    </label>
                                    <label class="text-xs text-gray-500">
                                        SKU: {{ $product->sku }} | Stok Sistem: <span class="text-gray-900 font-medium">{{ number_format($product->stock, 3) }}</span> {{ $product->baseUnit->symbol ?? '' }}
                                    </label>
                                </div>
                                <div class="w-full md:w-48">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Stok Fisik <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="items[{{ $index }}][physical_stock]" step="0.001" min="0"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                           value="{{ old('items.' . $index . '.physical_stock') }}" required>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($products->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        Tidak ada produk aktif untuk di-opname.
                    </div>
                @endif
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('inventory.opname.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Simpan Opname
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

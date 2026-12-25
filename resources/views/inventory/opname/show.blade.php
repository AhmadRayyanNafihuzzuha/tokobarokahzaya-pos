@extends('layouts.app')

@section('title', 'Detail Stok Opname')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Detail Stok Opname</h2>
            <a href="{{ route('inventory.opname.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800">← Kembali</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs font-semibold text-gray-500 uppercase">Nomor Opname</p>
                <p class="text-lg font-bold text-gray-900">{{ $opname->opname_number }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs font-semibold text-gray-500 uppercase">Tanggal</p>
                <p class="text-lg text-gray-900">{{ $opname->opname_date->format('d/m/Y H:i') }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs font-semibold text-gray-500 uppercase">Pengguna</p>
                <p class="text-lg text-gray-900">{{ $opname->user->name ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs font-semibold text-gray-500 uppercase">Status</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    {{ ucfirst($opname->status) }}
                </span>
            </div>
        </div>

        @if ($opname->notes)
            <div class="mb-6">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Catatan</p>
                <p class="text-gray-700">{{ $opname->notes }}</p>
            </div>
        @endif

        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Sistem</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Fisik</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Selisih</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($opname->items as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                            <div class="text-xs text-gray-500">{{ $item->product->sku }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="text-sm text-gray-500">{{ number_format($item->system_stock, 3) }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="text-sm font-medium text-gray-900">{{ number_format($item->physical_stock, 3) }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="text-sm font-medium
                                @if($item->difference > 0) text-green-600
                                @elseif($item->difference < 0) text-red-600
                                @else text-gray-500 @endif">
                                {{ $item->difference > 0 ? '+' : '' }}{{ number_format($item->difference, 3) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada item opname.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('inventory.opname.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection

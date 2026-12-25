@extends('layouts.app')

@section('title', 'Histori Stok')

@section('content')
<div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900">Histori Pergerakan Stok</h2>
        <p class="text-sm text-gray-500">Lihat seluruh histori perubahan stok barang di toko.</p>
    </div>

</div>

@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        {{ session('error') }}
    </div>
@endif

<div class="overflow-x-auto">
    <form method="GET" class="mb-6 flex flex-wrap gap-2">
        <div class="relative flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari produk (nama, SKU)..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>

        <select name="movement_type" class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
            <option value="">Semua Tipe</option>
            <option value="in" {{ request('movement_type') == 'in' ? 'selected' : '' }}>Stok Masuk</option>
            <option value="out" {{ request('movement_type') == 'out' ? 'selected' : '' }}>Stok Keluar</option>
            <option value="adjustment" {{ request('movement_type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
            <option value="opname" {{ request('movement_type') == 'opname' ? 'selected' : '' }}>Stok Opname</option>
        </select>

        <input type="date" name="from_date" value="{{ request('from_date') }}"
               class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
        <input type="date" name="to_date" value="{{ request('to_date') }}"
               class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">

        <button type="submit"
                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Filter
        </button>
        @if (request('search') || request('movement_type') || request('from_date') || request('to_date'))
            <a href="{{ route('inventory.movements.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Reset
            </a>
        @endif
    </form>

    <table class="min-w-full bg-white border border-gray-200 rounded-lg">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Masuk</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Keluar</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Saldo</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referensi</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($movements as $movement)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $movement->created_at->format('d/m/Y H:i') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $movement->product->name }}</div>
                        <div class="text-xs text-gray-500">{{ $movement->product->sku }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($movement->movement_type === 'in') bg-green-100 text-green-800
                            @elseif($movement->movement_type === 'out') bg-red-100 text-red-800
                            @elseif($movement->movement_type === 'adjustment') bg-blue-100 text-blue-800
                            @else bg-purple-100 text-purple-800 @endif">
                            {{ ucfirst($movement->movement_type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <span class="text-sm text-gray-900 {{ $movement->quantity_in > 0 ? 'text-green-600' : 'text-gray-400' }}">
                            @if($movement->quantity_in > 0) +{{ number_format($movement->quantity_in, 3) }} @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <span class="text-sm text-gray-900 {{ $movement->quantity_out > 0 ? 'text-red-600' : 'text-gray-400' }}">
                            @if($movement->quantity_out > 0) -{{ number_format($movement->quantity_out, 3) }} @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="text-sm font-medium text-gray-900">{{ number_format($movement->balance_after, 3) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-500">{{ $movement->user->name ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-500">{{ ucfirst($movement->reference_type) }} #{{ $movement->reference_id }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-500">{{ $movement->notes ?? '-' }}</div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                        Belum ada histori pergerakan stok.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $movements->links() }}
</div>
@endsection

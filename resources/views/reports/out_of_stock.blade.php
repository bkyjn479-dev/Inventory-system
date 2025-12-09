@extends('layouts.app')

@section('title', 'Laporan Stok Habis')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Stok Habis</h1>
        <p class="text-gray-600">Barang yang stoknya sudah habis dan perlu segera di-restock</p>
    </div>

    <!-- Summary Card (Web Only) -->
    <div class="no-print">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                    <i class="fas fa-times-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Barang Habis</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($items) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Stok Habis'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Daftar Barang Stok Habis</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Kode Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Nama Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Kategori</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Supplier</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Stok Minimum</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Harga</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Terakhir Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $key => $item)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->code }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->category->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->supplier->name ?? '-' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $item->min_stock }} {{ $item->unit }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada barang yang stok habis</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">
            <p style="margin: 0;"><strong>Total Barang Stok Habis:</strong> {{ count($items) }}</p>
            <p style="margin: 5px 0 0 0; color: #d32f2f;"><strong>Status: URGENT - Segera lakukan restock!</strong></p>
        </div>

        @include('reports.partials.print_footer')
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Laporan Berdasarkan Supplier')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Berdasarkan Supplier</h1>
        <p class="text-gray-600">Ringkasan inventory berdasarkan supplier barang</p>
    </div>

    <!-- Summary Card (Web Only) -->
    <div class="no-print">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-truck text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Supplier</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($suppliers) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Stok Berdasarkan Supplier'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Ringkasan Stok per Supplier</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Nama Supplier</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Jumlah Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Total Stok</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Total Nilai</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Kontak</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $key => $supplier)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $supplier->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $supplier->items->count() }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $supplier->items->sum('current_stock') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($supplier->items->sum(function($item) { return $item->current_stock * $item->price; }), 0, ',', '.') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $supplier->phone ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada supplier</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td colspan="1" style="border: 1px solid #000; padding: 8px; text-align: right;">TOTAL</td>
                        <td style="border: 1px solid #000; padding: 8px;"></td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $suppliers->flatMap(function($s) { return $s->items; })->count() }}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $suppliers->flatMap(function($s) { return $s->items; })->sum('current_stock') }}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: right;">Rp {{ number_format($suppliers->flatMap(function($s) { return $s->items; })->sum(function($item) { return $item->current_stock * $item->price; }), 0, ',', '.') }}</td>
                        <td style="border: 1px solid #000; padding: 8px;"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @include('reports.partials.print_footer')
    </div>
</div>

@endsection

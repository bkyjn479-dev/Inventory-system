@extends('layouts.app')

@section('title', 'Laporan Nilai Inventory')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Nilai Inventory</h1>
        <p class="text-gray-600">Ringkasan nilai inventory berdasarkan kategori dan supplier</p>
    </div>

    <!-- Summary Cards (Web Only) -->
    <div class="no-print grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-emerald-100 text-emerald-600 mr-4">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Nilai Inventory</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                    <i class="fas fa-boxes text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Unit Barang</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalQuantity }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Nilai Inventory'])

        <!-- Main Report Table by Category -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Nilai Inventory Berdasarkan Kategori</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Kategori</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Jumlah Unit</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Nilai Total</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">% dari Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $key => $category)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $category['name'] }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $category['total_quantity'] }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($category['total_value'], 0, ',', '.') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ number_format(($category['total_value'] / $totalValue) * 100, 1) }}%</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right;">TOTAL:</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $totalQuantity }}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: right;">Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: right;">100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Summary -->
        <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">
            <p style="margin: 0;"><strong>Total Unit Barang:</strong> {{ $totalQuantity }}</p>
            <p style="margin: 5px 0 0 0;"><strong>Total Nilai Inventory:</strong> Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
            <p style="margin: 5px 0 0 0;"><strong>Rata-rata Nilai per Unit:</strong> Rp {{ number_format($totalQuantity > 0 ? $totalValue / $totalQuantity : 0, 0, ',', '.') }}</p>
        </div>

        @include('reports.partials.print_footer')
    </div>
</div>

@endsection

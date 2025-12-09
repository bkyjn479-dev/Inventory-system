@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Stok Barang</h1>
        <p class="text-gray-600">Laporan lengkap kondisi stok barang saat ini</p>
    </div>

    <!-- Summary Cards (Web Only) -->
    <div class="no-print grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-boxes text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Barang</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalItems }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Stok Tersedia</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $inStockCount }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Stok Rendah</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $lowStockCount }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                    <i class="fas fa-times-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Stok Habis</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $outOfStockCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8" style="page-break-inside: avoid;">
        @include('reports.partials.print_header', ['reportTitle' => 'Stok Barang'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Daftar Stok Barang</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Kode Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Nama Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Kategori</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Stok</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Min</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Harga</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Total Nilai</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $key => $item)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->code }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->category->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $item->current_stock }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $item->min_stock }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($item->current_stock * $item->price, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">
                            @if($item->current_stock == 0)
                                <strong>HABIS</strong>
                            @elseif($item->current_stock <= $item->min_stock)
                                <strong>RENDAH</strong>
                            @else
                                OK
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td colspan="7" style="border: 1px solid #000; padding: 8px; text-align: right;">TOTAL:</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: right;">Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #000; padding: 8px;"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Summary Stats for Print -->
        <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 25%; padding: 5px;">
                        <strong>Total Barang:</strong> {{ $totalItems }}
                    </td>
                    <td style="width: 25%; padding: 5px;">
                        <strong>Stok Tersedia:</strong> {{ $inStockCount }}
                    </td>
                    <td style="width: 25%; padding: 5px;">
                        <strong>Stok Rendah:</strong> {{ $lowStockCount }}
                    </td>
                    <td style="width: 25%; padding: 5px;">
                        <strong>Stok Habis:</strong> {{ $outOfStockCount }}
                    </td>
                </tr>
            </table>
        </div>

        @include('reports.partials.print_footer')
    </div>
</div>

@endsection
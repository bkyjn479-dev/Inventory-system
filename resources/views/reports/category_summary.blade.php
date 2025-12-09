@extends('layouts.app')

@section('title', 'Laporan Ringkasan Kategori')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Ringkasan Kategori</h1>
        <p class="text-gray-600">Ringkasan inventory berdasarkan kategori barang</p>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Ringkasan Kategori'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Ringkasan Inventory per Kategori</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Kategori</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Item</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Total Stok</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Nilai Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $key => $category)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $category['name'] }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $category['item_count'] ?? 0 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $category['total_stock'] ?? 0 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($category['total_value'] ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty\n                    <tr>\n                        <td colspan="5" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada kategori</td>\n                    </tr>\n                    @endforelse\n                </tbody>\n            </table>\n        </div>\n\n        @include('reports.partials.print_footer')\n    </div>\n</div>\n\n@endsection\n
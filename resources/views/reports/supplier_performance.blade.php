@extends('layouts.app')

@section('title', 'Laporan Performa Supplier')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Performa Supplier</h1>
        <p class="text-gray-600">Analisis performa supplier berdasarkan turnover rate dan kesehatan stok</p>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Performa Supplier'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Performa Supplier</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Supplier</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Item</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Total Stok</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Nilai</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Rating</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $key => $supplier)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $supplier['name'] ?? 'N/A' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $supplier['item_count'] ?? 0 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $supplier['total_stock'] ?? 0 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($supplier['total_value'] ?? 0, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">-</td>
                    </tr>
                    @empty\n                    <tr>\n                        <td colspan="6" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada supplier</td>\n                    </tr>\n                    @endforelse\n                </tbody>\n            </table>\n        </div>\n\n        @include('reports.partials.print_footer')\n    </div>\n</div>\n\n@endsection\n
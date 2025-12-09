@extends('layouts.app')

@section('title', 'Laporan Ringkasan Pergerakan Stok')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Ringkasan Pergerakan Stok</h1>
        <p class="text-gray-600">Ringkasan perbandingan stok masuk dan keluar per barang</p>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Ringkasan Pergerakan Stok', 'reportDate' => isset($startDate) && isset($endDate) ? \Carbon\Carbon::parse($startDate)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('d M Y') : ''])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Ringkasan Pergerakan Stok per Barang</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Stok Masuk</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Stok Keluar</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Net Change</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Turnover Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary as $key => $item)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">\n                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>\n                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $item['name'] }}</td>\n                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><strong style="color: #2e7d32;">{{ $item['stock_in'] }}</strong></td>\n                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><strong style="color: #d32f2f;">{{ $item['stock_out'] }}</strong></td>\n                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $item['net_change'] }}</td>\n                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ number_format($item['turnover_rate'], 2) }}</td>\n                    </tr>\n                    @empty\n                    <tr>\n                        <td colspan="6" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada data pergerakan stok</td>\n                    </tr>\n                    @endforelse\n                </tbody>\n            </table>\n        </div>\n\n        @include('reports.partials.print_footer')\n    </div>\n</div>\n\n@endsection\n
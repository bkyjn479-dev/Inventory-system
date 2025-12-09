@extends('layouts.app')

@section('title', 'Laporan Analisis Biaya')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Analisis Biaya</h1>
        <p class="text-gray-600">Analisis biaya inventory dan operasional</p>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Analisis Biaya'])

        <!-- Main Report Content -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Analisis Biaya Inventory</h3>
            <p style="font-size: 11px; color: #666; margin: 10px 0;">Laporan analisis biaya inventory menampilkan ringkasan biaya terkait manajemen stok barang.</p>
            
            @if(isset($costData) && count($costData) > 0)
            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Keterangan</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Nilai (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($costData as $data)
                    <tr style="background-color: #fff;">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $data['label'] ?? 'Item' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ number_format($data['value'] ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p style="color: #666; margin: 10px 0;">Tidak ada data biaya yang tersedia untuk periode ini.</p>
            @endif
        </div>

        @include('reports.partials.print_footer')
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Laporan Stok Masuk')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Stok Masuk</h1>
        <p class="text-gray-600">Riwayat semua aktivitas penambahan stok barang</p>
    </div>

    <!-- Summary Card (Web Only) -->
    <div class="no-print">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-arrow-up text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Transaksi Stok Masuk</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($movements) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Stok Masuk'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Daftar Stok Masuk</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Tanggal</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Jumlah</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Supplier</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Keterangan</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $key => $movement)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $movement->item->name ?? '-' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><strong>{{ $movement->quantity }}</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $movement->item->supplier->name ?? '-' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $movement->notes ?? '-' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $movement->user->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada riwayat stok masuk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">
            <p style="margin: 0;"><strong>Total Transaksi:</strong> {{ count($movements) }}</p>
            <p style="margin: 5px 0 0 0;"><strong>Total Kuantitas Masuk:</strong> {{ $movements->sum('quantity') }} unit</p>
        </div>

        @include('reports.partials.print_footer')
    </div>
</div>

@endsection

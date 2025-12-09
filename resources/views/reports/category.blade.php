@extends('layouts.app')

@section('title', 'Laporan Berdasarkan Kategori')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Berdasarkan Kategori</h1>
        <p class="text-gray-600">Ringkasan inventory berdasarkan kategori barang</p>
    </div>

    <!-- Summary Card (Web Only) -->
    <div class="no-print">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Kategori</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($categories) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Stok Berdasarkan Kategori'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Ringkasan Stok per Kategori</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Nama Kategori</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Jumlah Barang</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Total Stok</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Total Nilai</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Stok Tersedia</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Stok Rendah</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Stok Habis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $key => $category)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $category->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $category->items->count() }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $category->items->sum('current_stock') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">Rp {{ number_format($category->items->sum(function($item) { return $item->current_stock * $item->price; }), 0, ',', '.') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $category->items->where('current_stock', '>', 0)->filter(function($item) { return $item->current_stock > $item->min_stock; })->count() }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $category->items->whereRaw(function($query) { return \DB::raw('current_stock > 0 AND current_stock <= min_stock'); })->count() }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $category->items->where('current_stock', 0)->count() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada kategori</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td colspan="1" style="border: 1px solid #000; padding: 8px; text-align: right;">TOTAL</td>
                        <td style="border: 1px solid #000; padding: 8px;"></td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $categories->flatMap(function($c) { return $c->items; })->count() }}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $categories->flatMap(function($c) { return $c->items; })->sum('current_stock') }}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: right;">Rp {{ number_format($categories->flatMap(function($c) { return $c->items; })->sum(function($item) { return $item->current_stock * $item->price; }), 0, ',', '.') }}</td>
                        <td colspan="3" style="border: 1px solid #000; padding: 8px;"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @include('reports.partials.print_footer')
    </div>
</div>

@endsection

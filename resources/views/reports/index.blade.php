@extends('layouts.app')

@section('title', 'Laporan Sistem')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Sistem</h1>
            <p class="text-gray-600">Kelola berbagai jenis laporan inventory</p>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-medium text-gray-900">Daftar Laporan</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Kategori</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Jenis Laporan</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Keterangan</th>
                        <th class="px-6 py-3 text-center text-sm font-medium text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Stock Reports -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-boxes text-blue-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Laporan Stok</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Laporan Stok Lengkap</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Melihat kondisi stok semua barang</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.stock') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Stok Rendah</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Barang Stok Rendah</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Daftar barang dengan stok minimal</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.low-stock') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-times-circle text-red-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Stok Habis</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Barang Habis</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Daftar barang yang tidak ada stok</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.out-of-stock') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <!-- Movement Reports -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-exchange-alt text-green-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Pergerakan Stok</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Stok Masuk</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Riwayat barang masuk ke gudang</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.stock-in') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-arrow-down text-red-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Stok Keluar</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Stok Keluar</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Riwayat barang keluar dari gudang</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.stock-out') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-chart-line text-purple-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Ringkasan</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Ringkasan Pergerakan</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Ringkasan masuk dan keluar stok</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.movement-summary') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <!-- Category Reports -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-tags text-purple-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Laporan Kategori</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Stok per Kategori</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Stok barang berdasarkan kategori</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.by-category') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-chart-pie text-indigo-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Ringkasan</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Ringkasan Kategori</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Analisis stok per kategori</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.category-summary') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <!-- Supplier Reports -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-truck text-orange-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Laporan Supplier</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Stok per Supplier</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Stok barang berdasarkan supplier</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.by-supplier') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-star text-yellow-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Performa</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Performa Supplier</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Evaluasi kinerja supplier</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.supplier-performance') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <!-- Financial Reports -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-dollar-sign text-emerald-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Laporan Keuangan</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Nilai Inventory</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Total nilai stok barang</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.inventory-value') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-calculator text-teal-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Analisis Biaya</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Analisis Biaya</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Analisis biaya dan marjin</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.cost-analysis') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <!-- Activity Reports -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-history text-gray-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Laporan Aktivitas</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Log Aktivitas</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Riwayat semua aktivitas sistem</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.activity-log') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-users text-slate-600 mr-2 text-lg"></i>
                                <span class="text-sm font-medium text-gray-900">Aktivitas User</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Aktivitas User</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Riwayat aktivitas per user</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('reports.user-activity') }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-600 hover:bg-slate-700 text-white text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Lihat
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

@endsection
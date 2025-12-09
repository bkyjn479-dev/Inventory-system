@extends('layouts.app')

@section('title', 'Laporan Log Aktivitas')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Log Aktivitas</h1>
        <p class="text-gray-600">Riwayat aktivitas sistem dan pengguna</p>
    </div>

    <!-- Summary Card (Web Only) -->
    <div class="no-print">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gray-100 text-gray-600 mr-4">
                    <i class="fas fa-history text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Aktivitas</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($logs) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Log Aktivitas'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Daftar Aktivitas</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Tanggal/Waktu</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">User</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Aksi</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Keterangan</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Model</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $key => $log)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $log->user->name ?? '-' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;"><strong>{{ ucfirst($log->action) }}</strong></td>\n                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $log->description ?? '-' }}</td>\n                        <td style="border: 1px solid #ddd; padding: 8px;">{{ class_basename($log->model) ?? '-' }}</td>\n                    </tr>\n                    @empty\n                    <tr>\n                        <td colspan="6" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada aktivitas</td>\n                    </tr>\n                    @endforelse\n                </tbody>\n            </table>\n        </div>\n\n        <!-- Summary -->\n        <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">\n            <p style="margin: 0;"><strong>Total Aktivitas:</strong> {{ count($logs) }}</p>\n        </div>\n\n        @include('reports.partials.print_footer')\n    </div>\n</div>\n\n@endsection\n
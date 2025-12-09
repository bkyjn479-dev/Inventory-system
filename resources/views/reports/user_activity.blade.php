@extends('layouts.app')

@section('title', 'Laporan Aktivitas User')

@section('content')
<div class="space-y-6">
    @include('reports.partials.print_actions')

    <!-- Heading (Web Only) -->
    <div class="no-print">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Aktivitas User</h1>
        <p class="text-gray-600">Ringkasan aktivitas pengguna sistem</p>
    </div>

    <!-- Printable Report Content -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        @include('reports.partials.print_header', ['reportTitle' => 'Aktivitas User'])

        <!-- Main Report Table -->
        <div style="margin: 20px 0;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">Ringkasan Aktivitas User</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">No</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">User</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">Role</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Total Aktivitas</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Create</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Update</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $key => $user)
                    <tr style="background-color: {{ $key % 2 == 0 ? '#fff' : '#f9f9f9' }};">
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $key + 1 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $user->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $user->role }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $user->activity_logs_count ?? 0 }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">-</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">-</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">-</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada data user</td>
                    </tr>
                    @endforelse\n                </tbody>\n            </table>\n        </div>\n\n        @include('reports.partials.print_footer')\n    </div>\n</div>\n\n@endsection\n
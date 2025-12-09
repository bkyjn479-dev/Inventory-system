<!-- Print Action Buttons -->
<div class="print-actions no-print flex gap-2 items-center justify-between">
    <div>
        <button onclick="window.print()" class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium transition-colors">
            <i class="fas fa-print mr-2"></i>Cetak Laporan
        </button>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-500 hover:bg-gray-600 text-white font-medium transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<style>
    @media print {
        .print-actions,
        .no-print {
            display: none !important;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        
        th {
            background-color: #f0f0f0 !important;
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        
        td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 11px;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        h1, h2, h3 {
            page-break-after: avoid;
        }
    }
</style>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Barcode - {{ now()->format('d/m/Y H:i') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { margin: 5px; padding: 5px; }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }
        .barcode-item {
            break-inside: avoid;
            page-break-inside: avoid;
        }
    </style>
</head>
<body class="bg-white p-2">
    <!-- Print Controls -->
    <div class="no-print mb-4 flex justify-between items-center bg-white p-4 rounded-lg border">
        <h1 class="text-2xl font-bold text-gray-900">Cetak Barcode</h1>
        <div class="space-x-2">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
            <button onclick="window.close()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-times mr-2"></i>Tutup
            </button>
        </div>
    </div>

    <!-- Barcode Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
        @forelse($items as $item)
        <div class="barcode-item bg-white border border-gray-300 rounded-lg p-3 text-center">
            <!-- Barcode Image dengan Multiple Fallback Sources -->
            <div style="margin: 10px 0; display: flex; align-items: center; justify-content: center; min-height: 90px; background: #f5f5f5; border-radius: 6px; border: 1px solid #e0e0e0;">
                <picture>
                    <source srcset="https://barcode.tec-it.com/barcode.ashx?data={{ urlencode($item->barcode ?: $item->code) }}&code=Code128&translate=yes&dpi=300&checksum=false" type="image/png">
                    <img src="https://api.barcode.tec-it.com/barcode/code128/{{ urlencode($item->barcode ?: $item->code) }}/400/100/false/false" 
                         alt="barcode-{{ $item->id }}" 
                         loading="lazy"
                         style="max-height: 85px; max-width: 100%; object-fit: contain;"
                         onerror="this.src='https://onlinebarcode.net/api/barcode/?code={{ urlencode($item->barcode ?: $item->code) }}&style=226&type=code128&width=400&height=100&xres=1&font=3';">
                </picture>
            </div>

            <!-- Item Information -->
            <div class="text-xs mt-2">
                <div class="font-bold text-gray-900 truncate text-xs leading-tight">{{ substr($item->name, 0, 25) }}</div>
                <div class="text-gray-600 text-xs leading-tight mt-1">{{ $item->code }}</div>
                @if($item->category)
                <div class="text-gray-500 text-xs leading-tight mt-1">{{ $item->category->name }}</div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full p-6 text-center text-gray-500 bg-white rounded-lg border">
            <p>Tidak ada item untuk dicetak</p>
        </div>
        @endforelse
    </div>

    <!-- Print Information -->
    <div class="no-print mt-8 p-4 bg-gray-50 rounded-lg">
        <h3 class="text-lg font-medium text-gray-900 mb-2">Informasi Cetak</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <span class="text-gray-600">Jumlah Barcode:</span>
                <span class="font-medium text-gray-900">{{ $items->count() }}</span>
            </div>
            <div>
                <span class="text-gray-600">Tanggal Cetak:</span>
                <span class="font-medium text-gray-900">{{ now()->format('d/m/Y H:i') }}</span>
            </div>
            <div>
                <span class="text-gray-600">Operator:</span>
                <span class="font-medium text-gray-900">{{ auth()->user()->name }}</span>
            </div>
            <div>
                <span class="text-gray-600">Format:</span>
                <span class="font-medium text-gray-900">CODE128</span>
            </div>
        </div>
    </div>
</body>
</html>
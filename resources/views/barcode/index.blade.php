@extends('layouts.app')

@section('title', 'Manajemen Barcode')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Barcode</h1>
            <p class="text-gray-600">Generate dan kelola barcode untuk barang</p>
        </div>
        <div class="flex space-x-2">
            <button onclick="printSelectedBarcodes()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium disabled:opacity-50 disabled:cursor-not-allowed" id="print-btn">
                <i class="fas fa-print mr-2"></i>Cetak Terpilih
            </button>
            <a href="{{ route('barcode.scan') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-qrcode mr-2"></i>Scan Barcode
            </a>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama barang atau kode..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                <a href="{{ route('barcode.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-times mr-2"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Items with Barcode Management -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Daftar Barang</h3>
                <div class="text-sm text-gray-600">
                    <input type="checkbox" id="select-all" class="mr-2">
                    <label for="select-all">Pilih Semua</label>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="select-all-header">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barcode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($items as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="item-checkbox" value="{{ $item->id }}" data-name="{{ $item->name }}">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($item->image)
                                <img class="h-10 w-10 rounded-lg object-cover mr-3" src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                                @else
                                <div class="h-10 w-10 rounded-lg bg-gray-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $item->code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->barcode)
                            <div class="flex items-center space-x-2">
                                <div class="text-sm font-medium text-gray-900">{{ $item->barcode }}</div>
                                <button onclick="showBarcode('{{ $item->barcode }}', '{{ $item->name }}')"
                                        class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @else
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                Belum ada
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $item->current_stock }}</div>
                            <div class="text-xs text-gray-500">{{ $item->unit }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                @if(!$item->barcode)
                                <a href="{{ route('barcode.generate', $item) }}"
                                   class="text-green-600 hover:text-green-900"
                                   onclick="return confirm('Generate barcode untuk {{ $item->name }}?')">
                                    <i class="fas fa-magic mr-1"></i>Generate
                                </a>
                                @else
                                <a href="{{ route('barcode.generate', $item) }}"
                                   class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-sync mr-1"></i>Regenerate
                                </a>
                                @endif
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('items.show', $item) }}" class="text-gray-600 hover:text-gray-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-qrcode text-4xl mb-2"></i>
                                <p>Tidak ada data barang</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($items->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $items->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Barcode Modal -->
<div id="barcode-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center">
    <div class="relative bg-white shadow-lg rounded-lg p-6 w-96">
        <div class="flex items-center justify-between mb-4 border-b pb-4">
            <h3 class="text-lg font-medium text-gray-900" id="modal-title">Barcode</h3>
            <button onclick="closeBarcodeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="text-center py-6">
            <div id="barcode-display" class="mb-4 bg-gray-100 rounded-lg p-6 flex items-center justify-center min-h-40 border-2 border-dashed border-gray-300">
                <span class="text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i>Loading barcode...</span>
            </div>
            <p class="text-sm font-mono text-gray-600 bg-gray-50 p-3 rounded border border-gray-200" id="barcode-text"></p>
        </div>
        <div class="flex justify-end space-x-2 mt-6 border-t pt-4">
            <button onclick="printSingleBarcode()" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg font-medium text-sm transition">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
            <button onclick="closeBarcodeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg font-medium text-sm transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
let currentBarcode = '';

document.addEventListener('DOMContentLoaded', function() {
    // Select all functionality
    const selectAllHeader = document.getElementById('select-all-header');
    const selectAll = document.getElementById('select-all');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const printBtn = document.getElementById('print-btn');

    function updatePrintButton() {
        const checkedBoxes = document.querySelectorAll('.item-checkbox:checked');
        printBtn.disabled = checkedBoxes.length === 0;
    }

    selectAllHeader.addEventListener('change', function() {
        itemCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        selectAll.checked = this.checked;
        updatePrintButton();
    });

    selectAll.addEventListener('change', function() {
        itemCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        selectAllHeader.checked = this.checked;
        updatePrintButton();
    });

    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(itemCheckboxes).some(cb => cb.checked);

            selectAllHeader.checked = allChecked;
            selectAll.checked = allChecked;
            updatePrintButton();
        });
    });

    updatePrintButton();
});

function showBarcode(barcode, name) {
    currentBarcode = barcode;
    document.getElementById('modal-title').textContent = `Barcode: ${name}`;
    document.getElementById('barcode-text').textContent = barcode;

    const modal = document.getElementById('barcode-modal');
    modal.classList.remove('hidden');

    // Load barcode from API with larger size - use multiple sources with fallback
    const barcodeDisplay = document.getElementById('barcode-display');
    barcodeDisplay.innerHTML = '<img src="https://barcode.tec-it.com/barcode.ashx?data=' + encodeURIComponent(barcode) + '&code=Code128&translate=yes&dpi=300&checksum=false" alt="barcode" style="max-height: 150px; max-width: 280px; object-fit: contain;" onerror="this.src=\'https://api.barcode.tec-it.com/barcode/code128/' + encodeURIComponent(barcode) + '/400/150/false/false\'; this.onerror=function(){ this.src=\'https://onlinebarcode.net/api/barcode/?code=' + encodeURIComponent(barcode) + '&style=226&type=code128&width=400&height=150&xres=1&font=3\'; };">';
}

function closeBarcodeModal() {
    document.getElementById('barcode-modal').classList.add('hidden');
    currentBarcode = '';
}

function printSingleBarcode() {
    const printWindow = window.open('', '_blank');
    const code = encodeURIComponent(currentBarcode);
    printWindow.document.write(`
        <html>
        <head>
            <title>Barcode - ${currentBarcode}</title>
            <style>
                body { text-align: center; padding: 20px; margin: 0; font-family: Arial, sans-serif; }
                .container { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; }
                .barcode { margin: 30px 0; }
                .barcode img { max-width: 95%; height: auto; }
                h2 { color: #333; margin-bottom: 20px; }
                p { font-size: 14px; color: #666; margin-top: 20px; font-family: monospace; }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>Barcode</h2>
                <div class="barcode">
                    <img src="https://barcode.tec-it.com/barcode.ashx?data=${code}&code=Code128&translate=yes&dpi=300&checksum=false" alt="barcode" style="max-height: 200px;" onerror="this.src='https://api.barcode.tec-it.com/barcode/code128/${code}/400/150/false/false'; this.onerror=function(){ this.src='https://onlinebarcode.net/api/barcode/?code=${code}&style=226&type=code128&width=400&height=150&xres=1&font=3'; };">
                </div>
                <p>${currentBarcode}</p>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    setTimeout(() => {
        printWindow.focus();
        printWindow.print();
    }, 250);
}

function printSelectedBarcodes() {
    const selectedItems = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => ({
        id: cb.value,
        name: cb.getAttribute('data-name')
    }));

    if (selectedItems.length === 0) {
        alert('Pilih minimal satu barang untuk dicetak');
        return;
    }

    if (selectedItems.length > 50) {
        alert('Maksimal 50 barang untuk dicetak sekaligus');
        return;
    }

    // Create form and submit with item_ids[] and default quantity=1
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = '{{ route("barcode.print") }}';

    // Append each item id as item_ids[] to match controller validation
    selectedItems.forEach(item => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'item_ids[]';
        input.value = item.id;
        form.appendChild(input);
    });

    // Default quantity per item (1) -- controller requires quantity
    const qtyInput = document.createElement('input');
    qtyInput.type = 'hidden';
    qtyInput.name = 'quantity';
    qtyInput.value = '1';
    form.appendChild(qtyInput);

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

// Close modal when clicking outside
document.getElementById('barcode-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBarcodeModal();
    }
});
</script>
@endsection
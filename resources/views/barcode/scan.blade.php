@extends('layouts.app')

@section('title', 'Scan Barcode')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h1 class="text-2xl font-bold text-gray-900">Scan Barcode</h1>
        <p class="text-gray-600">Gunakan kamera untuk scan barcode atau masukkan kode secara manual.</p>

        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Camera Scanner Section -->
            <div class="lg:col-span-2">
                <div class="bg-gray-900 rounded-lg overflow-hidden border-2 border-gray-300">
                    <div id="qr-reader" style="width: 100%; min-height: 400px;"></div>
                </div>
                <div class="mt-4 flex space-x-2">
                    <button id="start-camera-btn" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                        <i class="fas fa-camera mr-2"></i>Mulai Kamera
                    </button>
                    <button id="stop-camera-btn" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium hidden">
                        <i class="fas fa-stop mr-2"></i>Hentikan Kamera
                    </button>
                </div>
            </div>

            <!-- Manual Input Section -->
            <div>
                <div class="bg-gray-50 rounded-lg p-4 border">
                    <h3 class="font-medium text-gray-900 mb-4">Input Manual</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Barcode / Kode Barang</label>
                            <input id="barcode-input" type="text" placeholder="Masukkan barcode..."
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <button id="barcode-find-btn" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-search mr-2"></i>Cari
                        </button>
                    </div>

                    <div id="scan-message" class="mt-4 text-sm hidden"></div>
                </div>
            </div>
        </div>

        <!-- Scan Result Section -->
        <div id="scan-result" class="mt-6 hidden bg-green-50 border-2 border-green-300 rounded-lg p-6">
            <div class="flex items-start justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Detail Barang</h3>
                <button onclick="closeScanResult()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-sm text-gray-600">Nama Barang</p>
                    <p class="font-medium text-gray-900" id="result-name"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Kode</p>
                    <p class="font-medium text-gray-900" id="result-code"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Barcode</p>
                    <p class="font-medium text-gray-900" id="result-barcode"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Stok</p>
                    <p class="font-medium text-gray-900" id="result-stock"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Supplier</p>
                    <p class="font-medium text-gray-900" id="result-supplier"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Kategori</p>
                    <p class="font-medium text-gray-900" id="result-category"></p>
                </div>
            </div>

            <div class="border-t border-green-300 pt-4">
                <p class="text-sm font-medium text-gray-700 mb-3">Update Stok</p>
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Jumlah</label>
                        <input id="stock-qty" type="number" min="1" value="1" class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                    </div>
                    <div class="flex items-end">
                        <select id="stock-type" class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                            <option value="in">Stok Masuk</option>
                            <option value="out">Stok Keluar</option>
                        </select>
                    </div>
                </div>
                <button onclick="updateStock()" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-save mr-2"></i>Simpan Update Stok
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Include html5-qrcode library -->
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@1.2.5/minified/html5-qrcode.min.js"></script>

<script>
let html5QrcodeScanner = null;
let lastScannedCode = null;
const MIN_SCAN_INTERVAL = 2000; // Minimum 2 seconds between scans
let lastScanTime = 0;

document.addEventListener('DOMContentLoaded', function() {
    const startBtn = document.getElementById('start-camera-btn');
    const stopBtn = document.getElementById('stop-camera-btn');
    const input = document.getElementById('barcode-input');
    const findBtn = document.getElementById('barcode-find-btn');

    startBtn.addEventListener('click', startCamera);
    stopBtn.addEventListener('click', stopCamera);
    findBtn.addEventListener('click', handleManualSearch);

    // Allow Enter key to search
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            handleManualSearch();
        }
    });
});

function startCamera() {
    const startBtn = document.getElementById('start-camera-btn');
    const stopBtn = document.getElementById('stop-camera-btn');

    if (html5QrcodeScanner) {
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        return;
    }

    html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-reader",
        { fps: 10, qrbox: { width: 250, height: 250 } },
        false
    );

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    startBtn.classList.add('hidden');
    stopBtn.classList.remove('hidden');
}

function stopCamera() {
    const startBtn = document.getElementById('start-camera-btn');
    const stopBtn = document.getElementById('stop-camera-btn');

    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear().catch(error => {
            console.log('Error stopping camera:', error);
        });
        html5QrcodeScanner = null;
    }

    startBtn.classList.remove('hidden');
    stopBtn.classList.add('hidden');
}

function onScanSuccess(decodedText, decodedResult) {
    const now = Date.now();
    
    // Prevent duplicate scans within MIN_SCAN_INTERVAL
    if (now - lastScanTime < MIN_SCAN_INTERVAL) {
        return;
    }

    if (decodedText === lastScannedCode) {
        return;
    }

    lastScannedCode = decodedText;
    lastScanTime = now;

    // Search for the scanned barcode
    searchBarcode(decodedText);
}

function onScanFailure(error) {
    // Fail silently - scanner will keep trying
}

function handleManualSearch() {
    const barcode = document.getElementById('barcode-input').value.trim();
    if (!barcode) {
        showMessage('Masukkan barcode terlebih dahulu.', true);
        return;
    }
    searchBarcode(barcode);
}

function searchBarcode(barcode) {
    showMessage('Mencari barcode...', false);

    fetch('{{ route('barcode.find') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ barcode })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) {
            showMessage(data.message || 'Barang tidak ditemukan.', true);
            closeScanResult();
            return;
        }

        const item = data.item;
        document.getElementById('result-name').textContent = item.name;
        document.getElementById('result-code').textContent = item.code;
        document.getElementById('result-barcode').textContent = item.barcode || '-';
        document.getElementById('result-stock').textContent = item.current_stock + ' ' + (item.unit || '');
        document.getElementById('result-supplier').textContent = item.supplier || '-';
        document.getElementById('result-category').textContent = item.category || '-';
        document.getElementById('stock-qty').value = '1';
        document.getElementById('stock-type').value = 'in';

        document.getElementById('scan-result').classList.remove('hidden');
        showMessage('Barang ditemukan!', false);
        
        // Clear input
        document.getElementById('barcode-input').value = '';
    })
    .catch(err => {
        console.error(err);
        showMessage('Terjadi kesalahan saat mencari barcode.', true);
        closeScanResult();
    });
}

function updateStock() {
    const resultName = document.getElementById('result-name').textContent;
    const barcode = document.getElementById('result-barcode').textContent;
    const qty = parseInt(document.getElementById('stock-qty').value, 10);
    const type = document.getElementById('stock-type').value;

    if (!qty || qty <= 0) {
        alert('Jumlah tidak valid');
        return;
    }

    if (!confirm(`Update stok ${type === 'in' ? 'masuk' : 'keluar'} untuk ${resultName} sebanyak ${qty}?`)) {
        return;
    }

    fetch('{{ route('barcode.update.stock') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ barcode, type, quantity: qty })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || 'Gagal update stok');
            return;
        }
        
        alert('✓ Stok berhasil diupdate. Stok baru: ' + data.new_stock);
        
        // Update displayed stock
        document.getElementById('result-stock').textContent = data.new_stock;
        
        // Reset quantity
        document.getElementById('stock-qty').value = '1';
        
        // Re-enable camera if available
        if (html5QrcodeScanner) {
            lastScannedCode = null;
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan saat mengupdate stok');
    });
}

function closeScanResult() {
    document.getElementById('scan-result').classList.add('hidden');
    lastScannedCode = null;
}

function showMessage(text, isError = true) {
    const msg = document.getElementById('scan-message');
    msg.textContent = text;
    msg.classList.toggle('text-red-600', isError);
    msg.classList.toggle('text-green-600', !isError);
    msg.classList.remove('hidden');
    
    if (!isError) {
        setTimeout(() => msg.classList.add('hidden'), 3000);
    }
}
</script>
@endsection


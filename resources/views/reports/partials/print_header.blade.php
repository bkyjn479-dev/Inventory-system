<!-- Print Header Section -->
<div class="print-header" style="border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 20px; page-break-after: avoid;">
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 style="margin: 0; font-size: 18px; font-weight: bold;">SISTEM MANAJEMEN INVENTORY</h2>
        <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">Laporan {{ $reportTitle }}</p>
    </div>
    <div style="display: flex; justify-content: space-between; font-size: 11px; color: #333;">
        <div>
            <p style="margin: 5px 0;"><strong>Tanggal Cetak:</strong> {{ now()->format('d F Y H:i') }}</p>
            <p style="margin: 5px 0;"><strong>Operator:</strong> {{ auth()->user()->name }}</p>
        </div>
        <div style="text-align: right;">
            <p style="margin: 5px 0;"><strong>Role:</strong> {{ auth()->user()->getRoleLabel() }}</p>
            @if(isset($reportDate))
            <p style="margin: 5px 0;"><strong>Periode:</strong> {{ $reportDate }}</p>
            @endif
        </div>
    </div>
</div>

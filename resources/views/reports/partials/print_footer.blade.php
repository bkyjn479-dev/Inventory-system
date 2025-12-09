<!-- Print Footer Section -->
<div class="print-footer" style="border-top: 1px solid #ddd; padding-top: 15px; margin-top: 20px; font-size: 11px; color: #666; page-break-before: avoid;">
    <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <p style="margin: 0;"><strong>TTD Penyusun Laporan</strong></p>
            <p style="margin: 60px 0 0 0;">{{ auth()->user()->name }}</p>
        </div>
        <div style="text-align: center;">
            <p style="margin: 0;"><strong>Diperiksa oleh</strong></p>
            <p style="margin: 60px 0 0 0;">_______________</p>
        </div>
        <div style="text-align: right;">
            <p style="margin: 0;"><strong>Disetujui oleh</strong></p>
            <p style="margin: 60px 0 0 0;">_______________</p>
        </div>
    </div>
    <div style="text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ddd;">
        <p style="margin: 5px 0; font-size: 10px;">© {{ date('Y') }} Sistem Manajemen Inventory. Dokumen Confidential.</p>
    </div>
</div>

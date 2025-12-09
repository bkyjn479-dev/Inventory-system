<?php

namespace App\Services;

class BarcodeService
{
    /**
     * Generate Code128 barcode sebagai SVG atau menggunakan fallback API
     */
    public static function generateSvg($code)
    {
        // Gunakan barcode online API sebagai fallback
        return 'https://api.barcode.tec-it.com/barcode/code128/' . urlencode($code) . '/300/80/false/false';
    }

    /**
     * Generate barcode menggunakan library online dengan fallback
     */
    public static function generateImageUrl($code, $width = '300', $height = '80')
    {
        // Primary: onlinebarcode.net API
        return 'https://onlinebarcode.net/api/barcode/?code=' . urlencode($code) . '&style=226&type=code128&width=' . $width . '&height=' . $height . '&xres=1&font=3';
    }

    /**
     * Generate barcode dengan fallback ke multiple API sources
     */
    public static function getBarcodeSources($code)
    {
        return [
            // Primary source
            'https://onlinebarcode.net/api/barcode/?code=' . urlencode($code) . '&style=226&type=code128&width=300&height=80&xres=1&font=3',
            // Fallback sources
            'https://api.barcode.tec-it.com/barcode/code128/' . urlencode($code) . '/300/80/false/false',
            'https://barcode.tec-it.com/barcode.ashx?data=' . urlencode($code) . '&code=Code128&translate=yes&dpi=300&checksum=false',
        ];
    }
}

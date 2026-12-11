<?php

namespace App\Support;

class Qr
{
    /**
     * Buat QR Code sebagai data URI PNG. Mengembalikan null bila paket
     * chillerlan/php-qrcode atau ekstensi GD belum tersedia, sehingga
     * laporan PDF tetap bisa dibuat tanpa QR.
     */
    public static function dataUri(string $isi): ?string
    {
        if (! class_exists(\chillerlan\QRCode\QRCode::class) || ! extension_loaded('gd')) {
            return null;
        }

        try {
            $opsi = new \chillerlan\QRCode\QROptions([
                'outputType' => \chillerlan\QRCode\Output\QROutputInterface::GDIMAGE_PNG,
                'outputBase64' => true,
                'scale' => 4,
                'addQuietzone' => true,
            ]);

            return (new \chillerlan\QRCode\QRCode($opsi))->render($isi);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}

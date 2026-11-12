<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;

class ReportImageCompressor
{
    private const MAX_DIMENSION = 1920;

    private const QUALITY = 80;

    public function compress(UploadedFile $file): string
    {
        $image = imagecreatefromstring($file->get());

        if ($image === false) {
            throw new RuntimeException('Foto tidak dapat dibaca sebagai gambar.');
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, self::MAX_DIMENSION / max($width, $height));
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));
        $resized = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($resized === false) {
            imagedestroy($image);

            throw new RuntimeException('Foto tidak dapat diproses.');
        }

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled(
            $resized,
            $image,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height,
        );

        ob_start();
        $written = imagewebp($resized, null, self::QUALITY);
        $compressed = ob_get_clean();
        imagedestroy($image);
        imagedestroy($resized);

        if (! $written || $compressed === false) {
            throw new RuntimeException('Foto gagal dikompresi.');
        }

        return $compressed;
    }
}

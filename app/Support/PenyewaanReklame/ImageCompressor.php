<?php

namespace App\Support\PenyewaanReklame;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageCompressor
{
    /**
     * Simpan file upload; jika berupa gambar dan ekstensi GD tersedia,
     * resize proporsional (maks $maxDimension px) & kompres otomatis.
     * Dokumen non-gambar (PDF/Word) atau jika GD gagal akan disimpan apa adanya.
     */
    public static function storeOptimized(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $maxDimension = 1600,
        int $quality = 80
    ): string {
        $ext = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?? ''));
        $imageExts = ['jpg', 'jpeg', 'png', 'webp'];

        if (! in_array($ext, $imageExts, true) || ! extension_loaded('gd')) {
            return $file->store($directory, $disk);
        }

        $sourcePath = $file->getRealPath();
        if (! $sourcePath || ! is_file($sourcePath)) {
            return $file->store($directory, $disk);
        }

        $optimized = self::compressFile($sourcePath, $ext, $maxDimension, $quality);
        if ($optimized === null) {
            return $file->store($directory, $disk);
        }

        $originalSize = @filesize($sourcePath) ?: 0;
        if (! $optimized['resized'] && $originalSize > 0 && strlen($optimized['binary']) >= $originalSize) {
            return $file->store($directory, $disk);
        }

        $cleanDir = trim($directory, '/');
        $path = $cleanDir.'/'.Str::random(40).'.'.$optimized['extension'];
        $stored = Storage::disk($disk)->put($path, $optimized['binary']);

        if (! $stored) {
            return $file->store($directory, $disk);
        }

        return $path;
    }

    /**
     * @return array{binary: string, extension: string, resized: bool}|null
     */
    private static function compressFile(string $sourcePath, string $ext, int $maxDimension, int $quality): ?array
    {
        $image = self::loadImage($sourcePath, $ext);
        if (! $image instanceof GdImage) {
            return null;
        }

        if (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
            $image = self::applyExifOrientation($image, $sourcePath);
        }

        $origWidth = imagesx($image);
        $origHeight = imagesy($image);
        if ($origWidth <= 0 || $origHeight <= 0) {
            return null;
        }

        $resized = false;
        $targetWidth = $origWidth;
        $targetHeight = $origHeight;

        if ($origWidth > $maxDimension || $origHeight > $maxDimension) {
            $scale = $maxDimension / max($origWidth, $origHeight);
            $targetWidth = max(1, (int) round($origWidth * $scale));
            $targetHeight = max(1, (int) round($origHeight * $scale));
            $resized = true;
        }

        $useWebp = function_exists('imagewebp');
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas instanceof GdImage) {
            return null;
        }

        if ($useWebp) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);
        } else {
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $white);
        }

        imagecopyresampled(
            $canvas,
            $image,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $origWidth,
            $origHeight
        );

        ob_start();
        if ($useWebp) {
            $ok = imagewebp($canvas, null, $quality);
            $outputExt = 'webp';
        } else {
            imageinterlace($canvas, true);
            $ok = imagejpeg($canvas, null, $quality);
            $outputExt = 'jpg';
        }
        $binary = ob_get_clean();

        if (! $ok || ! is_string($binary) || $binary === '') {
            return null;
        }

        return [
            'binary' => $binary,
            'extension' => $outputExt,
            'resized' => $resized,
        ];
    }

    private static function loadImage(string $path, string $ext): ?GdImage
    {
        $image = match ($ext) {
            'jpg', 'jpeg' => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($path) : false,
            'png' => function_exists('imagecreatefrompng') ? @imagecreatefrompng($path) : false,
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };

        return $image instanceof GdImage ? $image : null;
    }

    private static function applyExifOrientation(GdImage $image, string $path): GdImage
    {
        $exif = @exif_read_data($path);
        $orientation = isset($exif['Orientation']) ? (int) $exif['Orientation'] : 1;

        $rotated = match ($orientation) {
            3 => @imagerotate($image, 180, 0),
            6 => @imagerotate($image, -90, 0),
            8 => @imagerotate($image, 90, 0),
            default => false,
        };

        return $rotated instanceof GdImage ? $rotated : $image;
    }
}

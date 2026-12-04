<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Small WebP copies of uploaded images for the galleries, so the home page does not pull
 * full-size screenshots. Made once on first use and kept under storage/thumbs/{width}/.
 * If GD is missing or the file can't be read, the original image is used.
 */
class Thumb
{
    public static function url(?string $path, int $width = 640): ?string
    {
        if (! $path) {
            return null;
        }
        $thumb = 'thumbs/'.$width.'/'.preg_replace('/\.[^.\/]+$/', '', $path).'.webp';
        $disk = Storage::disk('public');

        if ($disk->exists($thumb) || self::make($disk->path($path), $disk->path($thumb), $width)) {
            return Storage::url($thumb);
        }

        return Storage::url($path);
    }

    public static function make(string $src, string $dest, int $width): bool
    {
        if (! function_exists('imagewebp') || ! is_file($src)) {
            return false;
        }
        try {
            $data = @file_get_contents($src);
            $img = $data ? @imagecreatefromstring($data) : false;
            if (! $img) {
                return false;
            }
            $w = imagesx($img);
            $h = imagesy($img);
            if ($w > $width) {
                $scaled = imagescale($img, $width, (int) round($h * $width / $w), IMG_BICUBIC);
                imagedestroy($img);
                $img = $scaled;
            }
            if (! is_dir(dirname($dest))) {
                mkdir(dirname($dest), 0755, true);
            }
            imagepalettetotruecolor($img);
            imagealphablending($img, true);
            imagesavealpha($img, true);
            $ok = imagewebp($img, $dest, 80);
            imagedestroy($img);

            return $ok;
        } catch (\Throwable $e) {
            return false;
        }
    }
}

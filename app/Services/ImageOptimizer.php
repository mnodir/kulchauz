<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    private const QUALITY = 80;

    private const MAX_PIXELS = 24_000_000;

    public function store(UploadedFile $file, string $directory, int $maxSide = 1600): string
    {
        return $this->optimize($file->store($directory, 'public'), $maxSide);
    }

    /**
     * Re-encode a stored image into a lighter file and return its new path.
     */
    public function optimize(string $path, int $maxSide = 1600): string
    {
        $disk = Storage::disk('public');
        if (! function_exists('imagecreatefromstring') || ! $disk->exists($path)) {
            return $path;
        }

        $raw = $disk->get($path);
        $info = $raw ? @getimagesizefromstring($raw) : false;
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return $path;
        }
        $pixels = $info[0] * $info[1];
        if ($pixels > self::MAX_PIXELS || ! $this->hasMemoryFor($pixels)) {
            return $path;
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return $path;
        }

        $source = $this->applyOrientation($source, $raw, $info[2]);
        $image = $this->resize($source, $maxSide);
        [$encoded, $extension] = $this->encode($image, $info[2] !== IMAGETYPE_JPEG);

        if ($encoded === '' || strlen($encoded) >= strlen($raw)) {
            return $path;
        }

        $newPath = preg_replace('/\.[^.\/]+$/', '', $path).'.'.$extension;
        $disk->put($newPath, $encoded);
        if ($newPath !== $path) {
            $disk->delete($path);
        }

        return $newPath;
    }

    private function hasMemoryFor(int $pixels): bool
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        return $limit <= 0 || memory_get_usage() + $pixels * 10 < $limit;
    }

    private function applyOrientation(GdImage $image, string $raw, int $type): GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $image;
        }

        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $raw);
        rewind($stream);
        $exif = @exif_read_data($stream);
        fclose($stream);

        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle === 0 ? $image : (imagerotate($image, $angle, 0) ?: $image);
    }

    private function resize(GdImage $source, int $maxSide): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, $maxSide / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $target = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagefill($target, 0, 0, imagecolorallocatealpha($target, 0, 0, 0, 127));
        imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $target;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function encode(GdImage $image, bool $mayHaveAlpha): array
    {
        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($image, null, self::QUALITY);
            $extension = 'webp';
        } else {
            if ($mayHaveAlpha) {
                $flat = imagecreatetruecolor(imagesx($image), imagesy($image));
                imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
                imagecopy($flat, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                $image = $flat;
            }
            imageinterlace($image, true);
            imagejpeg($image, null, self::QUALITY);
            $extension = 'jpg';
        }

        return [(string) ob_get_clean(), $extension];
    }
}

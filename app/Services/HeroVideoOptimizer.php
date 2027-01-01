<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class HeroVideoOptimizer
{
    public function store(UploadedFile $file): string
    {
        $path = $file->store('hero', 'public');

        return $this->compress($path);
    }

    public function compress(string $path): string
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return $path;
        }

        $ffmpeg = $this->ffmpegBinary();
        if ($ffmpeg === null) {
            return $path;
        }

        $source = $disk->path($path);
        $targetRelative = preg_replace('/\.[^.\/]+$/', '', $path).'-web.mp4';
        $target = $disk->path($targetRelative);

        $command = [
            $ffmpeg,
            '-y',
            '-i', $source,
            '-vf', 'scale=\'min(1920,iw)\':-2',
            '-c:v', 'libx264',
            '-preset', 'medium',
            '-crf', '19',
            '-profile:v', 'high',
            '-pix_fmt', 'yuv420p',
            '-movflags', '+faststart',
            '-an',
            $target,
        ];

        $log = tempnam(sys_get_temp_dir(), 'kulcha-ffmpeg-');
        $process = proc_open($command, [
            0 => ['pipe', 'r'],
            1 => ['file', $log ?: sys_get_temp_dir().'/kulcha-ffmpeg.log', 'w'],
            2 => ['file', $log ?: sys_get_temp_dir().'/kulcha-ffmpeg.log', 'a'],
        ], $pipes);

        if (! is_resource($process)) {
            if (is_string($log)) {
                @unlink($log);
            }

            return $path;
        }

        fclose($pipes[0]);
        $status = proc_close($process);
        if (is_string($log)) {
            @unlink($log);
        }

        if ($status !== 0 || ! is_file($target) || filesize($target) < 1) {
            if (is_file($target)) {
                unlink($target);
            }

            return $path;
        }

        $disk->delete($path);

        return $targetRelative;
    }

    private function ffmpegBinary(): ?string
    {
        $candidates = ['/usr/bin/ffmpeg', '/usr/local/bin/ffmpeg'];
        foreach (explode(PATH_SEPARATOR, (string) getenv('PATH')) as $directory) {
            if ($directory !== '') {
                $candidates[] = rtrim($directory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'ffmpeg';
            }
        }

        foreach (array_unique($candidates) as $candidate) {
            if (is_executable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}

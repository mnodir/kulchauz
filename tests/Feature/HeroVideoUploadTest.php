<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroVideoUploadTest extends TestCase
{
    use RefreshDatabase;

    private string $storage;

    private string $originalPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storage = sys_get_temp_dir().'/kulcha-hero-'.uniqid();
        File::ensureDirectoryExists($this->storage.'/app');
        File::ensureDirectoryExists($this->storage.'/framework/views');
        $this->app->useStoragePath($this->storage);
        Storage::fake('public');
        $this->originalPath = (string) getenv('PATH');
    }

    protected function tearDown(): void
    {
        putenv('PATH='.$this->originalPath);
        File::deleteDirectory($this->storage);

        parent::tearDown();
    }

    public function test_admin_hero_video_is_compressed_when_ffmpeg_is_available(): void
    {
        $ffmpeg = is_executable('/tmp/kulcha-ffmpeg/ffmpeg') ? '/tmp/kulcha-ffmpeg/ffmpeg' : $this->ffmpegBinary();
        if ($ffmpeg === null) {
            $this->markTestSkipped('ffmpeg topilmadi.');
        }

        putenv('PATH='.dirname($ffmpeg).PATH_SEPARATOR.$this->originalPath);
        $admin = User::factory()->create(['is_admin' => true]);
        $upload = $this->sampleUpload();
        $originalSize = $upload->getSize();

        $this->actingAs($admin)->post(route('admin.media.save'), [
            'action' => 'add_slide',
            'type' => 'video',
            'title' => 'Non',
            'media_file' => $upload,
        ])->assertRedirect(route('dashboard').'#media');

        $slides = json_decode((string) file_get_contents(storage_path('app/hero_slides.json')), true);
        $src = (string) ($slides[array_key_last($slides)]['src'] ?? '');
        $relative = substr($src, strlen('storage/'));
        $disk = Storage::disk('public');

        $this->assertStringEndsWith('-web.mp4', $src);
        $this->assertTrue($disk->exists($relative));
        $this->assertLessThan($originalSize, $disk->size($relative));
        $this->assertCount(1, $disk->files('hero'));
        $this->assertStringContainsString('1920x', $this->probe($ffmpeg, $disk->path($relative)));
    }

    public function test_hero_video_is_kept_when_ffmpeg_is_missing(): void
    {
        putenv('PATH=/usr/bin:/bin');
        if ($this->ffmpegBinary() !== null) {
            $this->markTestSkipped('ffmpeg tizimda bor.');
        }

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.media.save'), [
            'action' => 'add_slide',
            'type' => 'video',
            'title' => 'Non',
            'media_file' => $this->sampleUpload(),
        ])->assertRedirect(route('dashboard').'#media');

        $slides = json_decode((string) file_get_contents(storage_path('app/hero_slides.json')), true);
        $src = (string) ($slides[array_key_last($slides)]['src'] ?? '');

        $this->assertStringEndsWith('.mp4', $src);
        $this->assertStringEndsNotWith('-web.mp4', $src);
        $this->assertTrue(Storage::disk('public')->exists(substr($src, strlen('storage/'))));
    }

    private function sampleUpload(): UploadedFile
    {
        $copy = $this->storage.'/hero-sample.mp4';
        copy(base_path('tests/Fixtures/hero-sample.mp4'), $copy);

        return new UploadedFile($copy, 'hero-sample.mp4', 'video/mp4', null, true);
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

    private function probe(string $ffmpeg, string $path): string
    {
        $process = proc_open([$ffmpeg, '-i', $path], [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ], $pipes);
        $this->assertIsResource($process);
        $output = stream_get_contents($pipes[1]).stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);

        return $output;
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Services\ImageOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageOptimizerTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_upload_is_resized_and_compressed(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $file = $this->largeImage();
        $originalSize = $file->getSize();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Tortlar',
            'name_ru' => 'Торты',
            'name_en' => 'Cakes',
            'image' => $file,
        ])->assertRedirect();

        $path = Category::query()->sole()->image;
        $disk = Storage::disk('public');
        $this->assertLessThan($originalSize, $disk->size($path));
        $this->assertSame(800, getimagesizefromstring($disk->get($path))[0]);
        $this->assertCount(1, $disk->files('categories'));
    }

    public function test_non_image_files_are_left_unchanged(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero/clip.mp4', 'video');

        $this->assertSame('hero/clip.mp4', app(ImageOptimizer::class)->optimize('hero/clip.mp4'));
        $this->assertSame('video', Storage::disk('public')->get('hero/clip.mp4'));
    }

    private function largeImage(): UploadedFile
    {
        $image = imagecreatetruecolor(1200, 900);
        for ($x = 0; $x < 1200; $x += 4) {
            imagefilledrectangle($image, $x, 0, $x + 3, 899, imagecolorallocate($image, $x % 255, ($x * 7) % 255, 120));
        }
        ob_start();
        imagepng($image, null, 0);

        return UploadedFile::fake()->createWithContent('photo.png', (string) ob_get_clean());
    }
}

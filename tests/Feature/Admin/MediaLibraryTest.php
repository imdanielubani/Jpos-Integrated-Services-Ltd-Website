<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Apartment;
use App\Models\Media;
use App\Models\User;
use App\Support\ResponsiveImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MediaLibraryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));
    }

    private function upload(UploadedFile $file, string $folder = 'apartments')
    {
        return $this->post('/team-desk/media', ['files' => [$file], 'folder' => $folder, 'alt' => 'A test photo']);
    }

    #[Test]
    public function images_are_re_encoded_as_webp_in_several_widths(): void
    {
        $this->upload(UploadedFile::fake()->image('lounge.jpg', 2000, 1500))->assertRedirect()->assertSessionHas('success');

        $media = Media::firstOrFail();
        $this->assertSame('image/webp', $media->mime);
        $this->assertSame(['480', '800', '1200', '1800'], array_map('strval', array_keys($media->variants)));
        $this->assertSame([2000, 1500], [$media->width, $media->height]);
        foreach ([$media->path, ...array_values($media->variants)] as $path) {
            Storage::disk('public')->assertExists($path);
            $this->assertStringEndsWith('.webp', $path);
        }
        $this->assertSame('lounge.jpg', $media->original_name);
    }

    #[Test]
    public function small_images_keep_their_size_and_get_one_variant(): void
    {
        $this->upload(UploadedFile::fake()->image('tiny.png', 300, 200));

        $this->assertSame(['300'], array_map('strval', array_keys(Media::firstOrFail()->variants)));
    }

    #[Test]
    public function files_that_are_not_images_or_pdfs_are_refused(): void
    {
        $script = UploadedFile::fake()->createWithContent('photo.jpg', '<?php echo "hi";');

        // Even when the name and reported type claim an image, decoding fails and nothing is stored.
        $this->upload($script)->assertSessionHas('error');
        $this->upload(UploadedFile::fake()->create('logo.svg', 4, 'image/svg+xml'))->assertSessionHasErrors('files.0');
        $this->assertSame(0, Media::count());
    }

    #[Test]
    public function media_in_use_cannot_be_deleted(): void
    {
        $this->upload(UploadedFile::fake()->image('bed.jpg', 900, 600));
        $media = Media::firstOrFail();
        Apartment::first()->images()->create(['src' => $media->reference(), 'alt' => 'Bed']);

        $this->delete("/team-desk/media/{$media->id}")->assertSessionHas('error');
        $this->assertModelExists($media);
    }

    #[Test]
    public function unused_media_is_deleted_with_its_files(): void
    {
        $this->upload(UploadedFile::fake()->image('old.jpg', 900, 600));
        $media = Media::firstOrFail();

        $this->delete("/team-desk/media/{$media->id}")->assertRedirect('/team-desk/media');

        $this->assertModelMissing($media);
        Storage::disk('public')->assertMissing($media->path);
    }

    #[Test]
    public function media_library_images_work_anywhere_on_the_website(): void
    {
        $this->upload(UploadedFile::fake()->image('hall.jpg', 1300, 800));
        $media = Media::firstOrFail();

        $image = ResponsiveImage::make($media->reference());

        $this->assertSame([480, 800, 1200], $image->widths);
        $this->assertStringContainsString('-800.webp', $image->url());
        $this->assertStringContainsString('480w', $image->srcset());
    }

    #[Test]
    public function people_without_media_permission_cannot_open_the_library(): void
    {
        $user = User::factory()->create()->assignRole('Spirits Manager');
        $user->roles->first()->revokePermissionTo('media.manage');
        $this->actingAs($user->fresh());

        $this->get('/team-desk/media')->assertForbidden();
        $this->upload(UploadedFile::fake()->image('x.jpg'))->assertForbidden();
    }
}

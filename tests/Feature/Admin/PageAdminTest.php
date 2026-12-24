<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Content\PageContent;
use App\Models\PageSection;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PageAdminTest extends TestCase
{
    private const BASE = '/team-desk/content/pages';

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));
    }

    private function section(string $page, string $key): PageSection
    {
        PageContent::sync($page);

        return PageSection::where('page', $page)->where('key', $key)->firstOrFail();
    }

    #[Test]
    public function every_page_is_listed_and_opens_in_the_editor(): void
    {
        $list = $this->get(self::BASE)->assertOk();
        foreach (PageContent::pages() as $key => $page) {
            $list->assertSee($page['label']);
            $this->get(self::BASE."/{$key}")->assertOk()->assertSee('Save draft');
        }
        $this->get(self::BASE.'/not-a-page')->assertNotFound();
    }

    #[Test]
    public function changes_wait_for_publishing_and_can_be_previewed(): void
    {
        $hero = $this->section('home', 'hero');

        $this->put(self::BASE."/home/sections/{$hero->id}", ['title' => 'Homes for every kind of stay.', 'video_mode' => 'keep'])->assertRedirect();
        $this->get('/')->assertDontSee('Homes for every kind of stay.');

        $this->get(self::BASE.'/home/preview')->assertRedirect(route('home'));
        $this->get('/')->assertSee('Homes for every kind of stay.')->assertSee('previewing unpublished page changes');
        $this->post(self::BASE.'/preview/end')->assertRedirect();
        $this->get('/')->assertDontSee('Homes for every kind of stay.');

        $this->post(self::BASE.'/home/publish')->assertRedirect();
        $this->get('/')->assertSee('Homes for every kind of stay.');
        $this->assertNull($hero->fresh()->draft);
    }

    #[Test]
    public function other_pages_change_their_wording_and_banner_picture(): void
    {
        $header = $this->section('about', 'header');
        $this->put(self::BASE."/about/sections/{$header->id}", [
            'title' => 'Hosting, trade and property under one roof.',
            'image' => [['src' => 'apartments/kitchen-gloss', 'alt' => 'A gloss kitchen']],
        ])->assertRedirect();
        $this->post(self::BASE.'/about/publish');

        $this->get('/about')->assertOk()->assertSee('Hosting, trade and property under one roof.')->assertSee('kitchen-gloss');
        $this->assertSame(['title', 'image'], array_keys($header->fresh()->content));
    }

    #[Test]
    public function unchanged_standard_content_is_not_stored(): void
    {
        $header = $this->section('contact', 'header');
        $defaults = PageContent::defaults('contact', 'header');

        $this->put(self::BASE."/contact/sections/{$header->id}", ['title' => $defaults['title'], 'image' => [$defaults['image']]])->assertRedirect();

        $this->assertNull($header->fresh()->draft);
    }

    #[Test]
    public function a_missing_photo_is_refused(): void
    {
        $header = $this->section('faq', 'header');
        $this->put(self::BASE."/faq/sections/{$header->id}", ['image' => [['src' => 'apartments/not-there', 'alt' => 'x']]])
            ->assertSessionHasErrors('image.0.src');
    }

    #[Test]
    public function the_hero_video_can_be_replaced_or_switched_off(): void
    {
        Storage::fake('public');
        $hero = $this->section('home', 'hero');

        $this->put(self::BASE."/home/sections/{$hero->id}", ['video_mode' => 'upload', 'video_file' => UploadedFile::fake()->create('clip.mp4', 900, 'video/mp4')])
            ->assertSessionHasNoErrors();
        $path = $hero->fresh()->draft['video'];
        $this->assertStringStartsWith('storage/page-videos/', $path);
        Storage::disk('public')->assertExists(substr($path, strlen('storage/')));
        $this->post(self::BASE.'/home/publish');
        $this->get('/')->assertSee($path);

        $this->put(self::BASE."/home/sections/{$hero->id}", ['video_mode' => 'none']);
        $this->post(self::BASE.'/home/publish');
        $this->get('/')->assertDontSee('<video', false)->assertDontSee('heroVideoToggle');
    }

    #[Test]
    public function only_video_files_are_accepted(): void
    {
        $hero = $this->section('home', 'hero');
        $this->put(self::BASE."/home/sections/{$hero->id}", ['video_mode' => 'upload', 'video_file' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('video_file');
        $this->put(self::BASE."/home/sections/{$hero->id}", ['video_mode' => 'upload'])->assertSessionHasErrors('video_file');
    }

    #[Test]
    public function search_title_and_description_can_be_set_per_page(): void
    {
        $seo = $this->section('real-estate.index', 'seo');
        $this->put(self::BASE."/real-estate.index/sections/{$seo->id}", ['title' => 'Property in Abuja', 'description' => 'Homes and land in Abuja.']);
        $this->post(self::BASE.'/real-estate.index/publish');

        $this->get('/real-estate')->assertSee('<title>Property in Abuja | ', false)->assertSee('content="Homes and land in Abuja."', false);
    }

    #[Test]
    public function a_section_can_return_to_the_standard_content(): void
    {
        $header = $this->section('faq', 'header');
        $header->update(['content' => ['title' => 'Old questions.']]);

        $this->post(self::BASE."/faq/sections/{$header->id}/reset")->assertRedirect();
        $this->post(self::BASE.'/faq/publish');

        $this->get('/faq')->assertDontSee('Old questions.')->assertSee(PageContent::defaults('faq', 'header')['title']);
    }

    #[Test]
    public function homepage_sections_can_be_hidden_and_reordered(): void
    {
        $spirits = $this->section('home', 'spirits-band');
        $this->post(self::BASE."/home/sections/{$spirits->id}/visibility")->assertRedirect();
        $this->get('/')->assertDontSee('id="spirits-title"', false);

        $about = $this->section('home', 'about');
        $order = PageSection::where('page', 'home')->whereNotIn('key', ['hero', 'seo'])->orderBy('sort_order')->pluck('id')
            ->reject(fn ($id) => $id === $about->id)->prepend($about->id)->values()->all();
        $this->post(self::BASE.'/home/order', ['order' => $order])->assertRedirect();

        $page = $this->get('/')->getContent();
        $this->assertLessThan(strpos($page, 'id="divisions-title"'), strpos($page, 'id="about-title"'));
    }

    #[Test]
    public function the_hero_cannot_be_hidden_and_other_pages_have_no_visibility_switch(): void
    {
        $this->post(self::BASE.'/home/sections/'.$this->section('home', 'hero')->id.'/visibility')->assertStatus(422);
        $this->post(self::BASE.'/about/sections/'.$this->section('about', 'header')->id.'/visibility')->assertNotFound();
        $this->put(self::BASE.'/about/sections/'.$this->section('home', 'hero')->id, [])->assertNotFound();
    }

    #[Test]
    public function people_without_content_access_cannot_edit_pages(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(self::BASE)->assertForbidden();
    }
}

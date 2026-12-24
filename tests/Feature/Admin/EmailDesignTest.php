<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Console\Commands\EmailBannersCommand;
use App\Mail\EmailTemplates;
use App\Mail\EmailTheme;
use App\Models\EmailTemplate;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EmailDesignTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        EmailTemplates::sync();
    }

    private function superAdmin(): User
    {
        return User::factory()->create()->assignRole('Super Admin');
    }

    #[Test]
    public function every_email_has_its_own_banner_picture(): void
    {
        $banners = EmailTemplate::pluck('banner', 'key');

        $this->assertCount(EmailTemplate::count(), $banners->unique());
        foreach ($banners as $key => $banner) {
            $this->assertSame($key, $banner);
            $this->assertFileExists(public_path("images/email/banners/{$banner}.jpg"));
        }
        $this->assertEqualsCanonicalizing(EmailTemplate::pluck('key')->all(), EmailBannersCommand::keys());
    }

    #[Test]
    public function the_preview_shows_logo_banner_and_the_chosen_colours(): void
    {
        config(['jpos.mail.color_accent' => '#aa3366', 'jpos.mail.color_footer' => '#0b3d2e']);
        $template = EmailTemplate::where('key', 'customer_contact')->firstOrFail();

        $this->actingAs($this->superAdmin())
            ->get(route('admin.emails.preview', $template))
            ->assertOk()
            ->assertSee('images/email/logo-on-light.png', false)
            ->assertSee('images/email/banners/customer_contact.jpg', false)
            ->assertSee('background:#aa3366', false)
            ->assertSee('background:#0b3d2e', false);
    }

    #[Test]
    public function a_different_banner_can_be_chosen_for_an_email(): void
    {
        $template = EmailTemplate::where('key', 'customer_contact')->firstOrFail();

        $this->actingAs($this->superAdmin())
            ->put(route('admin.emails.update', $template), [
                'subject' => $template->subject, 'heading' => $template->heading, 'body' => $template->body,
                'banner' => 'team_booking', 'is_enabled' => '1',
            ])->assertSessionHasNoErrors();

        $this->assertSame('team_booking', $template->fresh()->banner);
    }

    #[Test]
    public function email_colours_are_saved_in_settings_and_must_be_hex(): void
    {
        $this->actingAs($this->superAdmin());
        $fields = ['mail__from_name' => 'Jpos Integrated', 'mail__color_background' => '#ffffff', 'mail__color_accent' => '#123456', 'mail__color_footer' => '#000000'];

        $this->put(route('admin.settings.update', 'email'), $fields)->assertSessionHasNoErrors();
        $this->assertSame('#123456', config('jpos.mail.color_accent'));

        $this->put(route('admin.settings.update', 'email'), [...$fields, 'mail__color_accent' => 'red'])
            ->assertSessionHasErrors('mail__color_accent');
    }

    #[Test]
    public function text_stays_readable_on_light_and_dark_colours(): void
    {
        $this->assertSame('#12171c', EmailTheme::textOn('#f3efe7'));
        $this->assertSame('#ffffff', EmailTheme::textOn('#12171c'));
    }
}

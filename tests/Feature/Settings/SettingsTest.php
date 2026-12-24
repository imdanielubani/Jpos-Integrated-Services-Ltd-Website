<?php

declare(strict_types=1);

namespace Tests\Feature\Settings;

use App\Models\SettingRevision;
use App\Settings\Settings;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SettingsTest extends TestCase
{
    #[Test]
    public function saved_settings_appear_on_the_website(): void
    {
        app(Settings::class)->save('contact', ['contact.phone_primary' => '+234 800 000 0000']);
        app(Settings::class)->save('company', ['copyright' => 'Jpos Integrated Services LTD. All rights reserved.']);

        $this->get('/')
            ->assertOk()
            ->assertSee('+234 800 000 0000')
            ->assertSee('Jpos Integrated Services LTD. All rights reserved.');
    }

    #[Test]
    public function saved_settings_are_applied_on_the_next_request(): void
    {
        app(Settings::class)->save('whatsapp', ['whatsapp.number' => '2348000000000']);
        config(['jpos.whatsapp.number' => 'stale']);

        app(Settings::class)->apply();

        $this->assertSame('2348000000000', config('jpos.whatsapp.number'));
    }

    #[Test]
    public function each_save_keeps_a_revision(): void
    {
        app(Settings::class)->save('social', ['social.facebook' => 'https://facebook.com/example'], label: 'Added Facebook');

        $this->assertSame('Added Facebook', SettingRevision::where('group', 'social')->value('label'));
    }

    #[Test]
    public function settings_outside_the_registry_cannot_be_changed(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(Settings::class)->save('company', ['admin.path' => 'admin']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LiveAdminCommandTest extends TestCase
{
    private const STRONG = 'Kola-Nut-Harbour-47!';

    protected function setUp(): void
    {
        parent::setUp();
        // The leaked password check asks an outside service; answer "not found" here.
        Http::fake(['api.pwnedpasswords.com/*' => Http::response('')]);
    }

    #[Test]
    public function it_creates_a_verified_super_admin_with_a_strong_password(): void
    {
        config(['jpos.admin.live_email' => 'Owner@Example.test', 'jpos.admin.live_password' => self::STRONG]);

        $this->artisan('jpos:live-admin')->expectsOutputToContain('delete LIVE_ADMIN_PASSWORD')->assertSuccessful();

        $user = User::where('email', 'owner@example.test')->firstOrFail();
        $this->assertTrue($user->isSuperAdmin());
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check(self::STRONG, $user->password));
    }

    #[Test]
    public function a_weak_password_is_refused(): void
    {
        config(['jpos.admin.live_email' => 'owner@example.test', 'jpos.admin.live_password' => 'password123']);

        $this->artisan('jpos:live-admin')->assertFailed();
        $this->assertFalse(User::where('email', 'owner@example.test')->exists());
    }

    #[Test]
    public function an_existing_password_is_only_replaced_with_reset(): void
    {
        $user = User::factory()->create(['email' => 'owner@example.test', 'password' => Hash::make('Original-Pass-99!')]);
        config(['jpos.admin.live_email' => 'owner@example.test', 'jpos.admin.live_password' => self::STRONG]);

        $this->artisan('jpos:live-admin')->assertFailed();
        $this->assertTrue(Hash::check('Original-Pass-99!', $user->fresh()->password));

        $this->artisan('jpos:live-admin --reset')->assertSuccessful();
        $this->assertTrue(Hash::check(self::STRONG, $user->fresh()->password));
    }
}

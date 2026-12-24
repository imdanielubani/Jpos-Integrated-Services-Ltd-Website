<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LocalAdminCommandTest extends TestCase
{
    #[Test]
    public function it_creates_a_verified_super_admin_locally(): void
    {
        app()->detectEnvironment(fn () => 'local');
        config(['jpos.admin.local_email' => 'Tester@Example.test', 'jpos.admin.local_password' => 'Local-Pass-123!']);

        $this->artisan('jpos:local-admin')->assertSuccessful();

        $user = User::where('email', 'tester@example.test')->firstOrFail();
        $this->assertTrue($user->isSuperAdmin());
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('Local-Pass-123!', $user->password));
    }

    #[Test]
    public function it_refuses_to_run_outside_the_local_environment(): void
    {
        app()->detectEnvironment(fn () => 'production');
        config(['jpos.admin.local_email' => 'tester@example.test', 'jpos.admin.local_password' => 'Local-Pass-123!']);

        $this->artisan('jpos:local-admin')->assertFailed();
        $this->assertFalse(User::where('email', 'tester@example.test')->exists());
    }

    #[Test]
    public function it_uses_the_name_from_env_or_falls_back_to_the_role(): void
    {
        app()->detectEnvironment(fn () => 'local');
        config(['jpos.admin.local_email' => 'tester@example.test', 'jpos.admin.local_password' => 'Local-Pass-123!']);

        $this->artisan('jpos:local-admin')->assertSuccessful();
        $this->assertSame('Super Admin', User::where('email', 'tester@example.test')->value('name'));

        config(['jpos.admin.local_name' => 'Ada Obi']);
        $this->artisan('jpos:local-admin')->assertSuccessful();
        $this->assertSame('Ada Obi', User::where('email', 'tester@example.test')->value('name'));
    }
}

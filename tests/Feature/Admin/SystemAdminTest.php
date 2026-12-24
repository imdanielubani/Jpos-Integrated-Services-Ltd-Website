<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Backups\Backups;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SystemAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // These screens ask for the password again; treat it as just confirmed.
        $this->withSession(['auth.password_confirmed_at' => time()]);
        Storage::fake('local');
        Storage::fake('public');
    }

    #[Test]
    public function a_super_admin_can_back_up_download_and_delete(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->get('/team-desk/settings/system')->assertOk()->assertSee('No backups yet')->assertSee('Health check');
        $this->post('/team-desk/settings/system/backups')->assertSessionHas('success');

        $name = app(Backups::class)->all()->first()['name'];
        $this->get("/team-desk/settings/system/backups/{$name}")->assertOk()->assertDownload($name);
        $this->delete("/team-desk/settings/system/backups/{$name}")->assertRedirect();
        $this->assertTrue(app(Backups::class)->all()->isEmpty());
    }

    #[Test]
    public function only_real_backup_names_can_be_downloaded(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->get('/team-desk/settings/system/backups/..%2F.env')->assertNotFound();
        $this->get('/team-desk/settings/system/backups/jpos-backup-20260101-000000.zip')->assertNotFound();
    }

    #[Test]
    public function a_backup_restores_the_data_it_was_taken_from(): void
    {
        Storage::disk('public')->put('media/general/photo.webp', 'image bytes');
        $before = Faq::count();
        $name = app(Backups::class)->create();

        Faq::query()->delete();
        Storage::disk('public')->delete('media/general/photo.webp');
        $this->artisan('jpos:restore-backup', ['name' => $name, '--force' => true])->assertSuccessful();

        $this->assertSame($before, Faq::count());
        $this->assertSame('image bytes', Storage::disk('public')->get('media/general/photo.webp'));
    }

    #[Test]
    public function other_roles_cannot_reach_backups(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));

        $this->get('/team-desk/settings/system')->assertForbidden();
    }
}

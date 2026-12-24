<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Audit\Audit;
use App\Models\AuditLog;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AuditLogAdminTest extends TestCase
{
    #[Test]
    public function entries_can_be_filtered_viewed_and_exported(): void
    {
        $admin = User::factory()->create(['name' => 'Audit Tester'])->assignRole('Super Admin');
        $this->actingAs($admin);
        Audit::record('updated', 'settings', null, 'Changed the contact settings', ['contact.city' => 'Abuja'], ['contact.city' => 'Lagos', 'password' => 'secret-value']);
        Audit::record('created', 'faqs', null, 'Added a question');

        $this->get('/team-desk/settings/audit-log?module=settings')->assertOk()
            ->assertSee('Changed the contact settings')->assertDontSee('Added a question');

        $log = AuditLog::where('module', 'settings')->latest('id')->firstOrFail();
        $this->get("/team-desk/settings/audit-log/{$log->id}")->assertOk()
            ->assertSee('Lagos')->assertSee('[hidden]')->assertDontSee('secret-value');

        $csv = $this->get('/team-desk/settings/audit-log/export?module=settings')->assertOk()->streamedContent();
        $this->assertStringContainsString('Changed the contact settings', $csv);
    }

    #[Test]
    public function only_people_with_audit_access_can_read_it(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));

        $this->get('/team-desk/settings/audit-log')->assertForbidden();
    }
}

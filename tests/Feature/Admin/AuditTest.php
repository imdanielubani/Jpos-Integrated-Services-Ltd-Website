<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Audit\Audit;
use App\Models\Apartment;
use App\Models\AuditLog;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AuditTest extends TestCase
{
    #[Test]
    public function sensitive_values_are_never_stored(): void
    {
        $entry = Audit::record('updated', 'users', new: [
            'name' => 'Ada',
            'password' => 'secret-value',
            'two_factor_secret' => 'abc',
            'nested' => ['api_key' => 'k', 'city' => 'Abuja'],
        ]);

        $this->assertSame([
            'name' => 'Ada',
            'password' => '[hidden]',
            'two_factor_secret' => '[hidden]',
            'nested' => ['api_key' => '[hidden]', 'city' => 'Abuja'],
        ], $entry->fresh()->new_values);
    }

    #[Test]
    public function updates_record_only_changed_fields_before_and_after(): void
    {
        $apartment = Apartment::first();
        $oldName = $apartment->name;
        $apartment->fill(['name' => 'Renamed apartment', 'summary' => $apartment->summary]);

        $entry = Audit::save('apartments', $apartment);

        $this->assertSame(['name' => $oldName], $entry->old_values);
        $this->assertSame(['name' => 'Renamed apartment'], $entry->new_values);
        $this->assertSame($apartment->id, $entry->auditable_id);
        $this->assertSame('Renamed apartment', $apartment->fresh()->name);
    }

    #[Test]
    public function sign_ins_are_recorded_with_the_time(): void
    {
        $user = User::factory()->create();

        auth()->login($user);

        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertTrue(AuditLog::where('action', 'signed_in')->where('user_id', $user->id)->exists());
    }
}

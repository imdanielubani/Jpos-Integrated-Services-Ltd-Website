<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PasswordResetThrottleTest extends TestCase
{
    #[Test]
    public function the_forgot_password_form_is_rate_limited(): void
    {
        Notification::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('password.email'), ['email' => "person{$i}@example.test"])->assertStatus(302);
        }

        $this->post(route('password.email'), ['email' => 'another@example.test'])->assertStatus(429);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Mail\TemplatedMail;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EmailAdminTest extends TestCase
{
    private function template(string $key = 'customer_contact'): EmailTemplate
    {
        return EmailTemplate::where('key', $key)->firstOrFail();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email' => 'me@example.test'])->assignRole('Super Admin'));
    }

    #[Test]
    public function edits_change_the_email_and_can_be_restored(): void
    {
        $template = $this->template();
        $form = ['subject' => 'Thanks, {name}', 'heading' => 'Got it', 'body' => 'We have your message {reference}.', 'is_enabled' => '1'];

        $this->put("/team-desk/emails/templates/{$template->id}", $form)->assertSessionHasNoErrors();
        $this->get("/team-desk/emails/templates/{$template->id}/preview")->assertOk()->assertSee('Got it')
            ->assertHeader('Content-Security-Policy', "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; frame-ancestors 'self'");

        $this->post("/team-desk/emails/templates/{$template->id}/restore");
        $this->assertSame('Thank you for contacting us', $template->fresh()->heading);
    }

    #[Test]
    public function only_this_emails_placeholders_are_accepted(): void
    {
        $this->put('/team-desk/emails/templates/'.$this->template()->id, ['subject' => 'Hi', 'heading' => 'Hi', 'body' => 'Your {password}'])
            ->assertSessionHasErrors('body');
    }

    #[Test]
    public function a_test_goes_to_the_editor_and_is_marked_as_a_test(): void
    {
        Mail::fake();

        $this->post('/team-desk/emails/templates/'.$this->template('team_quote')->id.'/test')->assertRedirect();

        Mail::assertQueued(TemplatedMail::class, fn (TemplatedMail $m) => $m->hasTo('me@example.test'));
        $this->assertTrue(EmailLog::where('is_test', true)->exists());
        $this->get('/team-desk/emails/log')->assertOk()->assertSee('me@example.test')->assertSee('Test');
    }

    #[Test]
    public function the_invitation_cannot_be_switched_off(): void
    {
        $template = $this->template('account_invitation');

        $this->put("/team-desk/emails/templates/{$template->id}", ['subject' => 'Join', 'heading' => 'Join', 'body' => 'Use {link}']);

        $this->assertTrue($template->fresh()->is_enabled);
    }

    #[Test]
    public function managers_without_email_access_are_refused(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Spirits Manager'));

        $this->get('/team-desk/emails/templates')->assertForbidden();
    }
}

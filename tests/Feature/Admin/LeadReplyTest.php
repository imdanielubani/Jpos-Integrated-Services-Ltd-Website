<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Mail\TemplatedMail;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LeadReplyTest extends TestCase
{
    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->manager = User::factory()->create(['name' => 'Ada Manager'])->assignRole('Super Admin');
        $this->actingAs($this->manager);
    }

    private function lead(array $extra = []): Lead
    {
        return Lead::create(['category' => 'contact', 'name' => 'Grace Visitor', 'email' => 'grace@example.test', 'subject' => 'Booking question', ...$extra]);
    }

    #[Test]
    public function the_inbox_rows_open_the_enquiry_and_show_who_handles_it(): void
    {
        $lead = $this->lead();

        $this->get('/team-desk/leads')->assertOk()
            ->assertSee('Unassigned')
            ->assertSee('Assign to me')
            ->assertSee(route('admin.leads.show', $lead), false)
            ->assertDontSee('Nobody');
    }

    #[Test]
    public function an_enquiry_can_be_taken_on_from_the_inbox(): void
    {
        $lead = $this->lead();

        $this->post("/team-desk/leads/{$lead->id}/assign-me")->assertRedirect()->assertSessionHas('success');

        $this->assertSame($this->manager->id, $lead->fresh()->assigned_to);
        $this->get('/team-desk/leads')->assertSee('You')->assertDontSee('Unassigned');
    }

    #[Test]
    public function a_reply_is_emailed_to_the_customer_and_kept_in_the_history(): void
    {
        Mail::fake();
        $lead = $this->lead();

        $this->get("/team-desk/leads/{$lead->id}")->assertOk()->assertSee('Reply by email')->assertSee('Re: Booking question ('.$lead->reference.')');

        $this->post("/team-desk/leads/{$lead->id}/reply", [
            'reply_subject' => 'Re: Booking question',
            'reply' => "Thank you for asking.\n\nThe duplex is free that weekend.",
        ])->assertRedirect()->assertSessionHas('success', 'Reply sent to grace@example.test.');

        Mail::assertQueued(TemplatedMail::class, function (TemplatedMail $mail): bool {
            $mail->to('grace@example.test');
            $rendered = $mail->rendered();

            return $mail->templateKey === 'customer_reply'
                && $rendered->subject() === 'Re: Booking question'
                && str_contains(collect($rendered->blocks())->map(fn (array $block): string => (string) $block['html'])->implode(' '), 'The duplex is free that weekend.');
        });
        $this->assertDatabaseHas(EmailLog::class, ['template_key' => 'customer_reply', 'recipient' => 'grace@example.test']);

        $lead->refresh();
        $this->assertSame('contacted', $lead->status);
        $this->assertNotNull($lead->first_contacted_at);
        $this->assertSame($this->manager->id, $lead->assigned_to);
        $this->assertStringContainsString('The duplex is free that weekend.', $lead->notes()->where('kind', 'email')->value('body'));
        $this->get("/team-desk/leads/{$lead->id}")->assertSee('Emailed grace@example.test');
    }

    #[Test]
    public function the_reply_email_answers_to_the_support_inbox_not_the_customer(): void
    {
        config(['jpos.mail.reply_to' => 'support@example.test']);
        Mail::fake();
        $lead = $this->lead();

        $this->post("/team-desk/leads/{$lead->id}/reply", ['reply_subject' => 'Hello', 'reply' => 'A reply.']);

        Mail::assertQueued(TemplatedMail::class, fn (TemplatedMail $mail): bool => $mail->envelope()->replyTo[0]->address === 'support@example.test');
    }

    #[Test]
    public function a_reply_needs_a_subject_and_message(): void
    {
        Mail::fake();
        $lead = $this->lead();

        $this->post("/team-desk/leads/{$lead->id}/reply", ['reply_subject' => '', 'reply' => ''])->assertSessionHasErrors(['reply_subject', 'reply']);
        Mail::assertNothingQueued();
    }

    #[Test]
    public function a_switched_off_reply_template_is_reported_and_nothing_is_recorded(): void
    {
        Mail::fake();
        $lead = $this->lead();
        $this->post("/team-desk/leads/{$lead->id}/reply", ['reply_subject' => 'One', 'reply' => 'First.']);
        EmailTemplate::where('key', 'customer_reply')->update(['is_enabled' => false]);

        $this->post("/team-desk/leads/{$lead->id}/reply", ['reply_subject' => 'Two', 'reply' => 'Second.'])->assertSessionHas('error');

        $this->assertSame(1, $lead->notes()->where('kind', 'email')->count());
    }

    #[Test]
    public function enquiries_without_an_email_cannot_be_replied_to_by_email(): void
    {
        $lead = $this->lead(['email' => null, 'phone' => '+234 800 000 0000']);

        $this->get("/team-desk/leads/{$lead->id}")->assertSee('This enquiry has no email address.');
        $this->post("/team-desk/leads/{$lead->id}/reply", ['reply_subject' => 'Hi', 'reply' => 'Hello'])->assertStatus(422);
    }

    #[Test]
    public function people_who_can_only_view_leads_cannot_reply_or_take_them_on(): void
    {
        $lead = $this->lead();
        $viewer = User::factory()->create();
        $viewer->givePermissionTo('leads.view');
        $this->actingAs($viewer);

        $this->post("/team-desk/leads/{$lead->id}/reply", ['reply_subject' => 'Hi', 'reply' => 'Hello'])->assertForbidden();
        $this->post("/team-desk/leads/{$lead->id}/assign-me")->assertForbidden();
    }
}

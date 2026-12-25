<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Mail\FailureAlert;
use App\Mail\TemplatedMail;
use App\Models\EmailLog;
use App\Models\Lead;
use App\Models\User;
use App\Notifications\NewEnquiry;
use App\Notifications\TeamAlert;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class LiveAlertsTest extends TestCase
{
    private function contact(): void
    {
        $this->post('/contact', [
            'topic' => 'general', 'name' => 'Test Visitor', 'email' => 'visitor@example.com',
            'message' => 'Hello team.', 'consent' => '1',
        ]);
    }

    /** @return list<string> */
    private function teamRecipients(): array
    {
        return Mail::queued(TemplatedMail::class)
            ->filter(fn (TemplatedMail $m): bool => $m->templateKey === 'team_contact')
            ->map(fn (TemplatedMail $m): string => $m->to[0]['address'])
            ->sort()->values()->all();
    }

    #[Test]
    public function a_new_enquiry_also_reaches_each_team_member_who_asked_for_emails(): void
    {
        Mail::fake();
        config(['jpos.mail.notify_general' => 'general@example.test']);
        User::factory()->create(['email' => 'manager@example.test'])->assignRole('Apartments Manager');
        User::factory()->create(['email' => 'quiet@example.test', 'email_alerts' => false])->assignRole('Spirits Manager');
        User::factory()->create(['email' => 'editor@example.test'])->assignRole('Content Editor');
        User::factory()->create(['email' => 'away@example.test', 'is_active' => false])->assignRole('Property Manager');
        User::factory()->unverified()->create(['email' => 'invited@example.test'])->assignRole('Property Manager');

        $this->contact();

        $this->assertSame(['general@example.test', 'manager@example.test'], $this->teamRecipients());
    }

    #[Test]
    public function nobody_gets_the_same_enquiry_twice_when_their_address_is_the_division_inbox(): void
    {
        Mail::fake();
        config(['jpos.mail.notify_general' => 'Desk@Example.test']);
        User::factory()->create(['email' => 'desk@example.test'])->assignRole('Super Admin');

        $this->contact();

        $this->assertSame(['Desk@Example.test'], $this->teamRecipients());
    }

    #[Test]
    public function the_feed_returns_only_new_unread_alerts_of_the_signed_in_person(): void
    {
        $me = User::factory()->create()->assignRole('Super Admin');
        $other = User::factory()->create()->assignRole('Super Admin');
        $this->travelTo(now()->subMinutes(5));
        $me->notify(new NewEnquiry('Old one', 'Before the page opened', 'admin.leads.show', 1, 'general'));
        $this->travelBack();
        $since = now()->toIso8601String();
        $me->notify(new NewEnquiry('New contact message', 'JP-1: Hello', 'admin.leads.show', 1, 'general'));
        $other->notify(new NewEnquiry('Not mine', 'Someone else', 'admin.leads.show', 1, 'general'));

        $response = $this->actingAs($me)->getJson('/team-desk/notifications/feed?since='.urlencode($since));

        $response->assertOk()
            ->assertJsonPath('unread', 2)
            ->assertJsonPath('sound', true)
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.title', 'New contact message');
        $this->assertStringContainsString('/team-desk/notifications/', $response->json('items.0.url'));
        $this->assertNotEmpty($response->json('now'));
    }

    #[Test]
    public function the_feed_ignores_a_broken_since_value_and_needs_a_signed_in_person(): void
    {
        $this->getJson('/team-desk/notifications/feed')->assertUnauthorized();

        $me = User::factory()->create()->assignRole('Content Editor');
        $this->actingAs($me)->getJson('/team-desk/notifications/feed?since=not-a-date')
            ->assertOk()->assertJsonPath('items', []);
    }

    #[Test]
    public function each_person_chooses_enquiry_emails_and_the_alert_sound(): void
    {
        $me = User::factory()->create()->assignRole('Spirits Manager');

        $this->actingAs($me)->get('/team-desk/notifications')->assertOk()->assertSee('Alert settings')->assertSee('Email me new enquiries');
        $this->put('/team-desk/notifications/preferences', ['email_alerts' => '0', 'alert_sound' => '0'])->assertRedirect();

        $me->refresh();
        $this->assertFalse($me->email_alerts);
        $this->assertFalse($me->alert_sound);
        $this->getJson('/team-desk/notifications/feed')->assertJsonPath('sound', false);
    }

    #[Test]
    public function passing_a_lead_to_a_colleague_alerts_them_but_not_when_nothing_changed(): void
    {
        $boss = User::factory()->create(['name' => 'Ada Boss'])->assignRole('Super Admin');
        $colleague = User::factory()->create()->assignRole('Super Admin');
        $this->contact();
        $lead = Lead::firstOrFail();
        $colleague->notifications()->delete();

        $this->actingAs($boss)->put("/team-desk/leads/{$lead->id}", ['status' => 'new', 'assigned_to' => (string) $colleague->id])->assertRedirect();
        $this->put("/team-desk/leads/{$lead->id}", ['status' => 'contacted', 'assigned_to' => (string) $colleague->id])->assertRedirect();

        $alerts = $colleague->notifications()->get();
        $this->assertCount(1, $alerts);
        $this->assertSame('Assigned to you', $alerts[0]->data['title']);
        $this->assertStringContainsString('Ada Boss', $alerts[0]->data['body']);
        $this->actingAs($colleague)->get("/team-desk/notifications/{$alerts[0]->id}")->assertRedirect("/team-desk/leads/{$lead->id}");
    }

    #[Test]
    public function assigning_a_lead_to_yourself_does_not_alert_you(): void
    {
        $me = User::factory()->create()->assignRole('Super Admin');
        $this->contact();
        $lead = Lead::firstOrFail();
        $me->notifications()->delete();

        $this->actingAs($me)->put("/team-desk/leads/{$lead->id}", ['status' => 'new', 'assigned_to' => (string) $me->id]);

        $this->assertSame(0, $me->notifications()->count());
    }

    #[Test]
    public function a_failed_email_alerts_the_people_who_look_after_emails(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');
        $editor = User::factory()->create()->assignRole('Content Editor');
        $log = EmailLog::create(['template_key' => 'customer_contact', 'recipient' => 'visitor@example.com', 'subject' => 'Thanks', 'status' => 'queued']);

        (new TemplatedMail('customer_contact', ['name' => 'Visitor'], $log->id))->failed(new RuntimeException('SMTP refused'));

        $this->assertSame('failed', $log->fresh()->status);
        $alert = $admin->notifications()->firstOrFail();
        $this->assertSame(TeamAlert::class, $alert->type);
        $this->assertStringNotContainsString('visitor@example.com', $alert->data['body']);
        $this->assertSame(0, $editor->notifications()->count());
        $this->actingAs($admin)->get("/team-desk/notifications/{$alert->id}")->assertRedirect('/team-desk/emails/log');
    }

    #[Test]
    public function a_failed_test_send_raises_no_alert(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');
        $log = EmailLog::create(['template_key' => 'customer_contact', 'recipient' => 'me@example.com', 'subject' => 'Test', 'status' => 'failed', 'is_test' => true]);

        FailureAlert::raise($log);

        $this->assertSame(0, $admin->notifications()->count());
    }

    #[Test]
    public function the_dashboard_starts_the_live_alerts(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'))
            ->get('/team-desk')->assertOk()->assertSee('liveAlerts(', false)->assertSee('feedUrl', false)->assertSee('Notifications, 0 unread');
    }

    #[Test]
    public function the_bell_menu_lists_the_newest_notifications_with_their_date(): void
    {
        $me = User::factory()->create()->assignRole('Super Admin');
        $other = User::factory()->create()->assignRole('Super Admin');
        $this->travelTo(now()->subDays(3));
        $me->notify(new NewEnquiry('Older one', 'From three days ago', 'admin.leads.show', 1, 'general'));
        $this->travelBack();
        $me->notify(new NewEnquiry('Fresh one', 'Just arrived', 'admin.leads.show', 1, 'general'));
        $me->notifications()->where('data->title', 'Older one')->update(['read_at' => now()]);
        $other->notify(new NewEnquiry('Not mine', 'Someone else', 'admin.leads.show', 1, 'general'));

        $this->actingAs($me)->getJson('/team-desk/notifications/latest')
            ->assertOk()
            ->assertJsonPath('unread', 1)
            ->assertJsonCount(2, 'items')
            ->assertJsonPath('items.0.title', 'Fresh one')
            ->assertJsonPath('items.0.read', false)
            ->assertJsonPath('items.1.read', true)
            ->assertJson(['items' => [['when' => 'Today, '.now('Africa/Lagos')->format('H:i')]]]);

        $this->get('/team-desk')->assertSee('View all notifications')->assertSee('notifications\/latest', false);
    }

    #[Test]
    public function the_notifications_page_groups_by_day_and_shows_the_date(): void
    {
        $me = User::factory()->create()->assignRole('Super Admin');
        $me->notify(new NewEnquiry('Fresh one', 'Just arrived', 'admin.leads.show', 1, 'general'));

        $this->actingAs($me)->get('/team-desk/notifications')
            ->assertOk()
            ->assertSee('Today')
            ->assertSee(now('Africa/Lagos')->format('j M Y, H:i'));
    }
}

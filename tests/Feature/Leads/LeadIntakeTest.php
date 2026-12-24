<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use App\Events\LeadReceived;
use App\Leads\LeadIntake;
use App\Models\Lead;
use App\Models\QuoteRequest;
use App\Models\TradeAccount;
use App\Support\AgeGate;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LeadIntakeTest extends TestCase
{
    private function trade(array $extra = []): array
    {
        return [
            'business_name' => 'Test Lounge', 'contact_name' => 'Tola Test', 'email' => 'tola@example.test',
            'phone' => '08000000000', 'city' => 'Abuja', 'business_type' => 'bar', 'consent' => '1', ...$extra,
        ];
    }

    private function verified(): self
    {
        return $this->withUnencryptedCookie(AgeGate::cookieName(), '1');
    }

    #[Test]
    public function a_quote_request_is_saved_with_the_chosen_brands(): void
    {
        Event::fake([LeadReceived::class]);

        $this->verified()->post(route('spirits.quote'), $this->trade(['brands' => ['neft-vodka', 'teeling-whiskey']]))
            ->assertRedirect();

        $quote = QuoteRequest::with('items')->firstOrFail();
        $this->assertSame(['Neft Vodka', 'Teeling Whiskey'], $quote->items->pluck('brand_name')->sort()->values()->all());
        $this->assertSame('spirits', $quote->lead->division);
        $this->assertTrue($quote->lead->subjectRecord->is($quote));
        Event::assertDispatched(LeadReceived::class);
    }

    #[Test]
    public function a_trade_account_application_waits_for_a_decision(): void
    {
        $this->verified()->post(route('spirits.trade'), $this->trade(['registration' => 'RC123']))->assertRedirect();

        $account = TradeAccount::firstOrFail();
        $this->assertSame('pending', $account->fresh()->status);
        $this->assertSame('RC123', $account->registration_number);
        $this->assertSame('trade_account', $account->lead->category);
    }

    #[Test]
    public function contact_messages_go_to_the_division_that_answers_them(): void
    {
        $this->post(route('contact.store'), [
            'topic' => 'property', 'name' => 'Ngozi', 'email' => 'ngozi@example.test', 'message' => 'I would like to sell a plot.', 'consent' => '1',
        ])->assertRedirect();

        $lead = Lead::firstOrFail();
        $this->assertSame('real_estate', $lead->division);
        $this->assertSame('contact', $lead->category);
        $this->get(route('contact'))->assertSee($lead->reference);
    }

    #[Test]
    public function spam_trapped_submissions_are_not_saved(): void
    {
        $this->post(route('contact.store'), [
            'topic' => 'general', 'name' => 'Bot', 'email' => 'bot@example.test', 'message' => 'Buy things now please.', 'consent' => '1', 'website' => 'x',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, Lead::count());
    }

    #[Test]
    public function typed_prices_become_numbers_only_when_they_are_plain_amounts(): void
    {
        $this->assertSame(85000000, LeadIntake::amount('N85,000,000'));
        $this->assertSame(85000000, LeadIntake::amount('₦ 85,000,000'));
        $this->assertNull(LeadIntake::amount('85m'));
        $this->assertNull(LeadIntake::amount('Open to offers'));
        $this->assertNull(LeadIntake::amount(null));
    }
}

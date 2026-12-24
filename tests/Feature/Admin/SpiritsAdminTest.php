<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Events\TradeAccountDecided;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\QuoteRequest;
use App\Models\TradeAccount;
use App\Models\User;
use App\Support\AgeGate;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SpiritsAdminTest extends TestCase
{
    private function manager(): User
    {
        $user = User::factory()->create()->assignRole('Spirits Manager');
        $this->actingAs($user);

        return $user;
    }

    private function application(): TradeAccount
    {
        $lead = Lead::create(['category' => 'trade_account', 'name' => 'Tola', 'email' => 't@example.test']);

        return TradeAccount::create([
            'lead_id' => $lead->id, 'business_name' => 'Test Lounge', 'contact_name' => 'Tola', 'email' => 't@example.test',
            'phone' => '08000000000', 'business_type' => 'bar', 'city' => 'Abuja',
        ]);
    }

    #[Test]
    public function brand_edits_appear_in_the_trade_catalogue(): void
    {
        $this->manager();
        $brand = Brand::where('slug', 'neft-vodka')->firstOrFail();

        $this->put("/team-desk/spirits/brands/{$brand->id}", [
            'name' => 'Neft Vodka', 'slug' => 'neft-vodka', 'status' => 'published', 'category' => 'Vodka',
            'abv' => 40, 'sizes' => '70cl, 1L', 'tasting_notes' => 'Clean rye finish, updated note.',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(['70cl', '1L'], $brand->fresh()->sizes);
        $this->withUnencryptedCookie(AgeGate::cookieName(), '1')->get('/spirits/brands/neft-vodka')->assertSee('Clean rye finish, updated note.');
    }

    #[Test]
    public function approving_a_trade_account_records_who_decided_and_updates_the_lead(): void
    {
        Event::fake([TradeAccountDecided::class]);
        $user = $this->manager();
        $account = $this->application();

        $this->post("/team-desk/spirits/trade-accounts/{$account->id}/decision", ['decision' => 'approved'])->assertRedirect();

        $account->refresh();
        $this->assertSame('approved', $account->status);
        $this->assertSame($user->id, $account->decided_by);
        $this->assertNotNull($account->decided_at);
        $this->assertSame('converted', $account->lead->status);
        $this->assertTrue(AuditLog::where('auditable_type', $account->getMorphClass())->where('auditable_id', $account->id)->exists());
        Event::assertDispatched(TradeAccountDecided::class);
    }

    #[Test]
    public function rejecting_needs_a_reason_and_decisions_cannot_be_overwritten(): void
    {
        $this->manager();
        $account = $this->application();

        $this->post("/team-desk/spirits/trade-accounts/{$account->id}/decision", ['decision' => 'rejected'])->assertSessionHasErrors('decision_note');
        $this->post("/team-desk/spirits/trade-accounts/{$account->id}/decision", ['decision' => 'rejected', 'decision_note' => 'No registration.'])->assertRedirect();
        $this->post("/team-desk/spirits/trade-accounts/{$account->id}/decision", ['decision' => 'approved'])->assertSessionHas('error');

        $this->assertSame('rejected', $account->fresh()->status);
    }

    #[Test]
    public function quote_progress_is_saved(): void
    {
        $this->manager();
        $this->withUnencryptedCookie(AgeGate::cookieName(), '1')->post('/spirits/quote', [
            'business_name' => 'Test Hotel', 'contact_name' => 'Ada', 'email' => 'a@example.test', 'phone' => '08000000000',
            'city' => 'Abuja', 'business_type' => 'hotel', 'brands' => ['bd-xo'], 'consent' => '1',
        ]);
        $quote = QuoteRequest::with('items')->firstOrFail();

        $this->put("/team-desk/spirits/quotes/{$quote->id}", ['status' => 'quoted', 'cases' => [$quote->items[0]->id => 12]])->assertRedirect();

        $this->assertSame('quoted', $quote->fresh()->status);
        $this->assertSame(12, $quote->items[0]->fresh()->cases);
        $this->assertSame('in_progress', $quote->lead->fresh()->status);
    }

    #[Test]
    public function apartment_managers_cannot_reach_the_spirits_module(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Apartments Manager'));

        $this->get('/team-desk/spirits/brands')->assertForbidden();
        $this->get('/team-desk/spirits/trade-accounts')->assertForbidden();
    }
}

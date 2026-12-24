<?php

declare(strict_types=1);

namespace Tests\Feature\Spirits;

use App\Support\AgeGate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SpiritsPagesTest extends TestCase
{
    private function verified(): self
    {
        return $this->withUnencryptedCookie(AgeGate::cookieName(), '1');
    }

    /** @return array<string, array{string}> */
    public static function gatedPages(): array
    {
        return [
            'landing' => ['/spirits'],
            'catalogue' => ['/spirits/brands'],
            'brand' => ['/spirits/brands/neft-vodka'],
            'quote' => ['/spirits/quote'],
            'distributor' => ['/spirits/distributor'],
            'trade account' => ['/spirits/trade-account'],
        ];
    }

    #[Test]
    #[DataProvider('gatedPages')]
    public function every_spirits_page_is_behind_the_age_gate(string $path): void
    {
        $this->get($path)->assertRedirect(route('spirits.age', ['redirect' => $path]));
        $this->verified()->get($path)->assertOk()->assertSee(config('jpos.spirits.responsible_drinking'));
    }

    #[Test]
    public function the_age_check_page_asks_for_confirmation(): void
    {
        $this->get(route('spirits.age'))
            ->assertOk()
            ->assertSee('Are you 18 or over?')
            ->assertSee('noindex', false);
    }

    #[Test]
    public function no_prices_or_checkout_appear_anywhere_in_spirits(): void
    {
        foreach (self::gatedPages() as [$path]) {
            $this->verified()->get($path)
                ->assertDontSee('₦')
                ->assertDontSee('Add to cart')
                ->assertDontSee('"offers"', false);
        }
    }

    #[Test]
    public function the_catalogue_filters_by_category(): void
    {
        $this->verified()->get(route('spirits.brands', ['category' => 'Tequila']))
            ->assertOk()
            ->assertSee('Padre Añejo')
            ->assertDontSee('Neft Vodka bottle');
    }

    #[Test]
    public function a_brand_page_shows_verified_facts_and_a_quote_link(): void
    {
        $this->verified()->get(route('spirits.brand', 'neft-vodka'))
            ->assertOk()
            ->assertSee('40% ABV')
            ->assertSee(route('spirits.quote', ['brand' => 'neft-vodka']), false);
    }

    #[Test]
    public function the_quote_form_validates_then_reports_honestly(): void
    {
        $this->verified()->post(route('spirits.quote.store'), [])
            ->assertSessionHasErrors(['business_name', 'business_type', 'brands', 'email', 'phone', 'consent']);

        $this->verified()->post(route('spirits.quote.store'), [
            'business_name' => 'Test Lounge', 'business_type' => 'bar', 'city' => 'Abuja',
            'contact_name' => 'Test Buyer', 'email' => 'buyer@example.com', 'phone' => '+234 800 000 0000',
            'brands' => ['neft-vodka'], 'consent' => '1',
        ])->assertRedirect();

        // The outcome is shown once, then the form returns.
        $this->verified()->get(route('spirits.quote'))->assertSee('has reached our team')->assertSee('Neft Vodka');
        $this->verified()->get(route('spirits.quote'))->assertDontSee('has reached our team');
    }

    #[Test]
    public function a_valid_distributor_application_shows_the_not_sent_outcome(): void
    {
        $this->verified()->followingRedirects()->post(route('spirits.distributor.store'), [
            'business_name' => 'Test Distribution', 'city' => 'Abuja', 'regions' => 'FCT',
            'contact_name' => 'Test Person', 'email' => 'test@example.com', 'phone' => '08000000000', 'consent' => '1',
        ])->assertOk()->assertSee('has reached our team')->assertSee('Test Distribution');
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Support\AgeGate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AgeGateTest extends TestCase
{
    #[Test]
    public function the_homepage_hides_the_spirits_portfolio_until_age_is_confirmed(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Please confirm you are 18 or over', false)
            ->assertDontSee(route('spirits.brand', 'neft-vodka'));
    }

    #[Test]
    public function the_homepage_shows_all_ten_brands_once_age_is_confirmed(): void
    {
        $response = $this->withUnencryptedCookie(AgeGate::cookieName(), '1')->get('/');

        $response->assertOk()
            ->assertSee(route('spirits.quote'))
            ->assertSee(route('spirits.distributor'));

        foreach (['B&amp;D VSOP', 'B&amp;D XO', 'Lord Ascalon', 'Neft Vodka', 'Padre Añejo', 'Padre Blanco', 'Padre Azul Reposado', 'Teeling Whiskey', 'Xiaman', 'Buen Amigo'] as $name) {
            $response->assertSee($name, false);
        }
    }

    #[Test]
    public function confirming_age_sets_the_cookie_and_returns_to_the_requested_page(): void
    {
        $this->post(route('spirits.age.confirm'), ['confirm' => 'yes', 'redirect' => '/#spirits'])
            ->assertRedirect('/#spirits')
            ->assertPlainCookie(AgeGate::cookieName(), '1');
    }

    #[Test]
    public function declining_returns_home_without_the_cookie(): void
    {
        $this->post(route('spirits.age.confirm'), ['confirm' => 'no'])
            ->assertRedirect(route('home'))
            ->assertCookieMissing(AgeGate::cookieName());
    }

    #[Test]
    #[DataProvider('unsafeRedirects')]
    public function it_never_redirects_off_site(string $target): void
    {
        $this->post(route('spirits.age.confirm'), ['confirm' => 'yes', 'redirect' => $target])
            ->assertRedirect(route('spirits.index', absolute: false));
    }

    /** @return iterable<string, array{string}> */
    public static function unsafeRedirects(): iterable
    {
        yield 'absolute url' => ['https://example.com'];
        yield 'protocol relative' => ['//example.com'];
        yield 'backslash trick' => ['/\\example.com'];
        yield 'tab trick' => ["/\t/example.com"];
        yield 'line break trick' => ["/\n/example.com"];
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature\Apartments;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BookingFlowTest extends TestCase
{
    private const SLUG = 'one-bedroom-suite-abuja';

    /** @return array<string, string|int> */
    private function stay(int $from = 40, int $nights = 3): array
    {
        return [
            'checkin' => now()->addDays($from)->format('Y-m-d'),
            'checkout' => now()->addDays($from + $nights)->format('Y-m-d'),
            'guests' => 2,
        ];
    }

    /** @return array<string, string|int> */
    private function details(): array
    {
        return [...$this->stay(), 'name' => 'Ada Guest', 'email' => 'ada@example.com', 'phone' => '+234 800 000 0000', 'consent' => '1'];
    }

    #[Test]
    public function the_details_step_requires_dates(): void
    {
        $this->get(route('apartments.book', self::SLUG))
            ->assertRedirect()
            ->assertSessionHas('notice', 'Choose your arrival and departure dates to continue.');
    }

    #[Test]
    public function the_details_step_rejects_booked_nights_and_too_many_guests(): void
    {
        $this->get(route('apartments.book', ['slug' => self::SLUG, ...$this->stay(3, 1)]))
            ->assertSessionHas('notice', 'Some of these nights are already booked. Please choose other dates.');

        $this->get(route('apartments.book', ['slug' => self::SLUG, ...$this->stay(), 'guests' => 5]))
            ->assertSessionHas('notice', 'This home sleeps up to 2 guests.');
    }

    #[Test]
    public function the_details_step_shows_the_form_and_estimate(): void
    {
        $this->get(route('apartments.book', ['slug' => self::SLUG, ...$this->stay()]))
            ->assertOk()
            ->assertSee('Your details')
            ->assertSee('name="email"', false)
            ->assertSee('₦295,000'); // 3 × 95,000 + 10,000 cleaning
    }

    #[Test]
    public function details_are_validated(): void
    {
        $this->from(route('apartments.book', ['slug' => self::SLUG, ...$this->stay()]))
            ->post(route('apartments.book.store', self::SLUG), [...$this->stay(), 'email' => 'nope'])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'consent']);
    }

    #[Test]
    public function the_honeypot_blocks_bots(): void
    {
        $this->post(route('apartments.book.store', self::SLUG), [...$this->details(), 'website' => 'spam'])
            ->assertSessionHasErrors('website');
    }

    #[Test]
    public function guest_details_never_appear_in_urls(): void
    {
        $response = $this->post(route('apartments.book.store', self::SLUG), [...$this->details(), 'step' => 'review']);

        $response->assertRedirect(route('apartments.book.review', self::SLUG));
        $this->assertStringNotContainsString('ada', strtolower($response->headers->get('Location')));
    }

    #[Test]
    public function review_then_send_ends_on_an_honest_status_page(): void
    {
        $this->post(route('apartments.book.store', self::SLUG), [...$this->details(), 'step' => 'review']);

        $this->get(route('apartments.book.review', self::SLUG))
            ->assertOk()
            ->assertSee('Ada Guest')
            ->assertSee('No payment is taken on this website.');

        $this->post(route('apartments.book.store', self::SLUG), [...$this->details(), 'step' => 'confirm'])
            ->assertRedirect(route('apartments.book.status', self::SLUG));

        $this->get(route('apartments.book.status', self::SLUG))
            ->assertOk()
            ->assertSee('has not been sent')
            ->assertSee('nothing was sent')
            ->assertDontSee('confirmed!')
            ->assertSee('wa.me', false);
    }

    #[Test]
    public function the_status_page_cannot_be_opened_directly(): void
    {
        $this->get(route('apartments.book.status', self::SLUG))->assertRedirect(route('apartments.show', self::SLUG));
    }
}

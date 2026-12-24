<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Admin\Dashboard\DashboardStats;
use App\Admin\Dashboard\Period;
use App\Models\BookingEnquiry;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DashboardTest extends TestCase
{
    private function lead(string $category, string $when): Lead
    {
        $lead = Lead::create(['category' => $category, 'name' => 'Test', 'email' => 't@example.test']);
        $lead->forceFill(['created_at' => now()->modify($when)])->save();

        return $lead;
    }

    #[Test]
    public function the_overview_counts_real_records_in_the_chosen_period(): void
    {
        $this->lead('quote', '-2 days');
        $this->lead('contact', '-3 days');
        $this->lead('contact', '-40 days');
        BookingEnquiry::create(['apartment_name' => 'Flat']);

        $user = User::factory()->create()->assignRole('Super Admin');
        $stats = new DashboardStats(Period::fromRequest(Request::create('/', 'GET', ['range' => '30d'])));
        $cards = collect($stats->cards($user))->keyBy('key');

        $this->assertSame(2, $cards['leads']['value']);
        $this->assertSame(1, $cards['leads']['previous']);
        $this->assertSame(1, $cards['bookings']['value']);
        $this->assertSame(3, array_sum(array_column($stats->enquiriesOverTime($user), 'value')));
        $this->assertCount(30, $stats->enquiriesOverTime($user));
    }

    #[Test]
    public function each_role_sees_only_its_own_figures(): void
    {
        $editor = User::factory()->create()->assignRole('Content Editor');
        $apartments = User::factory()->create()->assignRole('Apartments Manager');
        $stats = new DashboardStats(Period::fromRequest(Request::create('/')));

        $this->assertSame([], $stats->cards($editor));
        $this->assertSame(['leads', 'bookings'], array_column($stats->cards($apartments), 'key'));
        $this->assertArrayNotHasKey('Brands live', $stats->catalogue($apartments));
    }

    #[Test]
    public function the_overview_page_renders_with_a_period_filter(): void
    {
        $this->lead('contact', '-1 day');
        $user = User::factory()->create(['name' => 'Ada Owner'])->assignRole('Super Admin');

        $this->actingAs($user)->get('/team-desk?range=7d')
            ->assertOk()
            ->assertSee('Ada')
            ->assertSee('Enquiries over time')
            ->assertSee('Last 7 days')
            ->assertSee('Show as a table');
    }

    #[Test]
    public function invalid_or_huge_custom_ranges_fall_back_to_thirty_days(): void
    {
        $this->assertSame('30d', Period::fromRequest(Request::create('/', 'GET', ['range' => 'custom', 'from' => 'nope', 'to' => '2027-01-01']))->key);
        $this->assertSame('30d', Period::fromRequest(Request::create('/', 'GET', ['range' => 'custom', 'from' => '2010-01-01', 'to' => '2026-01-01']))->key);
        $this->assertSame('custom', Period::fromRequest(Request::create('/', 'GET', ['range' => 'custom', 'from' => now()->subDays(5)->format('Y-m-d'), 'to' => now()->format('Y-m-d')]))->key);
    }

    #[Test]
    public function long_periods_are_grouped_by_month(): void
    {
        $period = Period::fromRequest(Request::create('/', 'GET', ['range' => '12m']));

        $this->assertSame('month', $period->bucket());
    }
}

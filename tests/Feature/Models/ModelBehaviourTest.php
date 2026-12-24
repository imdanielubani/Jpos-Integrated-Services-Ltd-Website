<?php

declare(strict_types=1);

namespace Tests\Feature\Models;

use App\Models\Apartment;
use App\Models\AuditLog;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ModelBehaviourTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function audit_entries_cannot_be_changed_or_deleted(): void
    {
        $entry = AuditLog::create(['action' => 'updated', 'module' => 'apartments', 'user_name' => 'Ada']);

        try {
            $entry->update(['action' => 'deleted']);
            $this->fail('An audit entry was changed.');
        } catch (LogicException) {
        }

        try {
            $entry->delete();
            $this->fail('An audit entry was deleted.');
        } catch (LogicException) {
        }

        $this->assertDatabaseHas('audit_logs', ['id' => $entry->id, 'action' => 'updated']);
    }

    #[Test]
    public function leads_get_a_readable_reference_and_their_division(): void
    {
        $lead = Lead::create(['category' => 'quote', 'name' => 'Chidi', 'email' => 'chidi@example.test']);

        $this->assertMatchesRegularExpression('/^JL-[2-9A-HJKMNP-Z]{6}$/', $lead->reference);
        $this->assertSame('spirits', $lead->division);
        $this->assertSame('new', $lead->fresh()->status);
    }

    #[Test]
    public function apartments_keep_the_record_shape_the_website_uses(): void
    {
        $apartment = Apartment::create([
            'slug' => 'test-flat', 'name' => 'Test Flat', 'status' => 'published', 'city_key' => 'abuja', 'city' => 'Abuja',
            'summary' => 'A flat.', 'description' => ['One.'], 'amenities' => ['WiFi'], 'house_rules' => [],
            'nightly_rate' => 100000, 'cleaning_fee' => 10000,
        ]);
        $apartment->images()->create(['src' => 'apartments/kitchen-gloss', 'alt' => 'Kitchen', 'sort_order' => 1]);
        $apartment->blockedDates()->create(['starts_on' => '2027-03-01', 'ends_on' => '2027-03-04']);

        $content = $apartment->fresh()->toContent();

        $this->assertSame(['nightly' => 100000, 'cleaning_fee' => 10000], $content['rates']);
        $this->assertSame([['src' => 'apartments/kitchen-gloss', 'alt' => 'Kitchen']], $content['photos']);
        $this->assertSame([['from' => '2027-03-01', 'to' => '2027-03-04']], $content['unavailable']);
        $this->assertSame('Abuja', $content['area']);
    }
}

<?php

declare(strict_types=1);

namespace App\Leads;

use App\Events\LeadReceived;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Property;
use App\Models\PropertySubmission;
use App\Models\QuoteRequest;
use App\Models\TradeAccount;
use Illuminate\Support\Facades\DB;

/**
 * Saves every website form into the lead inbox, together with the record
 * its review needs (a trade account, a quote, a property submission).
 * Everything for one submission is written in a single transaction.
 */
final class LeadIntake
{
    /** Contact topics and the division whose team answers them. */
    private const CONTACT_DIVISIONS = [
        'apartments' => 'apartments',
        'spirits' => 'spirits',
        'property' => 'real_estate',
        'projects' => 'general',
        'general' => 'general',
    ];

    /** @param array<string, mixed> $details */
    public function contact(array $details, string $topicLabel, ?string $sourcePage = null): Lead
    {
        return $this->store(fn (): Lead => Lead::create([
            'category' => 'contact',
            'division' => self::CONTACT_DIVISIONS[$details['topic']] ?? 'general',
            'name' => $details['name'],
            'email' => $details['email'],
            'phone' => $details['phone'] ?? null,
            'subject' => $topicLabel,
            'message' => $details['message'],
            'details' => ['topic' => $details['topic']],
            'source_page' => $sourcePage,
        ]));
    }

    /** @param array<string, mixed> $details */
    public function quote(array $details, ?string $sourcePage = null): Lead
    {
        return $this->store(function () use ($details, $sourcePage): Lead {
            $brands = Brand::whereIn('slug', $details['brands'])->get(['id', 'name']);
            $lead = Lead::create([
                ...$this->tradeContact($details),
                'category' => 'quote',
                'subject' => 'Trade quote: '.$brands->pluck('name')->implode(', '),
                'details' => collect($details)->only(['business_type', 'role', 'volume', 'frequency', 'city'])->filter()->all(),
                'source_page' => $sourcePage,
            ]);

            $quote = QuoteRequest::create([
                'lead_id' => $lead->id,
                'business_name' => $details['business_name'],
                'contact_name' => $details['contact_name'],
                'email' => $details['email'],
                'phone' => $details['phone'],
                'business_type' => $details['business_type'],
                'delivery_location' => $details['city'],
                'notes' => trim(implode("\n", array_filter([
                    isset($details['volume']) ? "Volume: {$details['volume']}" : null,
                    isset($details['frequency']) ? "Frequency: {$details['frequency']}" : null,
                    $details['message'] ?? null,
                ]))) ?: null,
            ]);
            foreach ($brands as $brand) {
                $quote->items()->create(['brand_id' => $brand->id, 'brand_name' => $brand->name]);
            }
            $lead->subjectRecord()->associate($quote)->save();

            return $lead;
        });
    }

    /** @param array<string, mixed> $details */
    public function distributor(array $details, ?string $sourcePage = null): Lead
    {
        return $this->store(fn (): Lead => Lead::create([
            ...$this->tradeContact($details),
            'category' => 'distributor',
            'subject' => "Distribution in {$details['regions']}",
            'details' => collect($details)->only(['role', 'city', 'registration', 'years', 'regions', 'current_brands', 'storage'])->filter(fn ($v) => $v !== null && $v !== '')->all(),
            'source_page' => $sourcePage,
        ]));
    }

    /** @param array<string, mixed> $details */
    public function tradeAccount(array $details, ?string $sourcePage = null): Lead
    {
        return $this->store(function () use ($details, $sourcePage): Lead {
            $lead = Lead::create([
                ...$this->tradeContact($details),
                'category' => 'trade_account',
                'subject' => "Trade account for {$details['business_name']}",
                'details' => collect($details)->only(['role', 'business_type', 'registration', 'monthly_volume', 'city'])->filter()->all(),
                'source_page' => $sourcePage,
            ]);

            $account = TradeAccount::create([
                'lead_id' => $lead->id,
                'business_name' => $details['business_name'],
                'contact_name' => $details['contact_name'],
                'email' => $details['email'],
                'phone' => $details['phone'],
                'business_type' => $details['business_type'],
                'city' => $details['city'],
                'registration_number' => $details['registration'] ?? null,
                'details' => collect($details)->only(['role', 'monthly_volume', 'message'])->filter()->all(),
            ]);
            $lead->subjectRecord()->associate($account)->save();

            return $lead;
        });
    }

    /** @param array<string, mixed> $details */
    public function propertyEnquiry(Property $property, array $details, string $interestLabel, ?string $sourcePage = null): Lead
    {
        return $this->store(function () use ($property, $details, $interestLabel, $sourcePage): Lead {
            $lead = new Lead([
                'category' => 'property_enquiry',
                'name' => $details['name'],
                'email' => $details['email'],
                'phone' => $details['phone'],
                'subject' => "{$interestLabel}: {$property->title}",
                'message' => $details['message'] ?? null,
                'details' => ['interest' => $details['interest'], 'property' => $property->title],
                'source_page' => $sourcePage,
            ]);
            $lead->subjectRecord()->associate($property);
            $lead->save();

            return $lead;
        });
    }

    /** @param array<string, mixed> $details */
    public function propertySubmission(array $details, string $typeLabel, ?string $sourcePage = null): Lead
    {
        return $this->store(function () use ($details, $typeLabel, $sourcePage): Lead {
            $location = "{$details['area']}, {$details['city']}";
            $lead = Lead::create([
                'category' => 'property_submission',
                'name' => $details['name'],
                'email' => $details['email'],
                'phone' => $details['phone'],
                'subject' => "{$typeLabel} in {$location}",
                'message' => $details['description'],
                'details' => collect($details)->only(['relationship', 'type', 'city', 'area', 'bedrooms', 'price', 'title_document'])->filter(fn ($v) => $v !== null && $v !== '')->all(),
                'source_page' => $sourcePage,
            ]);

            $submission = PropertySubmission::create([
                'lead_id' => $lead->id,
                'owner_name' => $details['name'],
                'email' => $details['email'],
                'phone' => $details['phone'],
                'relationship' => $details['relationship'],
                'listing_type' => $details['type'],
                'location' => $location,
                'asking_price' => self::amount($details['price'] ?? null),
                'bedrooms' => $details['bedrooms'] ?? null,
                'description' => $details['description'],
                'details' => collect($details)->only(['price', 'title_document', 'city', 'area'])->filter()->all(),
            ]);
            $lead->subjectRecord()->associate($submission)->save();

            return $lead;
        });
    }

    /** A plain number from a typed price such as "N85,000,000"; anything else is kept as text only. */
    public static function amount(?string $price): ?int
    {
        $digits = preg_replace('/[^\d]/', '', (string) $price);

        return $digits !== '' && strlen($digits) <= 15 && preg_match('/^[\sN₦,.\d]+$/u', (string) $price) ? (int) $digits : null;
    }

    /** @param array<string, mixed> $details */
    private function tradeContact(array $details): array
    {
        return [
            'name' => $details['contact_name'],
            'company' => $details['business_name'],
            'email' => $details['email'],
            'phone' => $details['phone'],
            'message' => $details['message'] ?? null,
        ];
    }

    private function store(callable $write): Lead
    {
        $lead = DB::transaction($write);
        LeadReceived::dispatch($lead);

        return $lead;
    }
}

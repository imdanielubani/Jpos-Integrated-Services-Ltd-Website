<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Fluent;

/**
 * Schema.org JSON-LD for listings and products.
 *
 * Records not yet verified by Jpos produce no structured data, so search
 * engines are never given unconfirmed facts. Products never carry offers or prices.
 */
final class StructuredData
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function apartment(Fluent $apartment): array
    {
        if (! $apartment->verified) {
            return [];
        }

        return [[
            '@context' => 'https://schema.org',
            '@type' => 'Apartment',
            'name' => $apartment->name,
            'description' => $apartment->summary,
            'url' => route('apartments.show', $apartment->slug),
            'image' => collect($apartment->photos)->map(fn (array $p): string => ResponsiveImage::make($p['src'])->url(1200))->all(),
            'numberOfRooms' => $apartment->bedrooms,
            'numberOfBathroomsTotal' => $apartment->bathrooms,
            'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => $apartment->max_guests],
            'amenityFeature' => collect($apartment->amenities)->map(fn (string $a): array => [
                '@type' => 'LocationFeatureSpecification', 'name' => $a, 'value' => true,
            ])->all(),
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => $apartment->city, 'addressCountry' => 'NG'],
            'containedInPlace' => [
                '@type' => 'LodgingBusiness',
                'name' => 'Jpos Apartments',
                'parentOrganization' => ['@id' => url('/').'#organization'],
            ],
        ]];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function brand(Fluent $brand): array
    {
        return [array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $brand->name,
            'brand' => ['@type' => 'Brand', 'name' => $brand->house],
            'category' => $brand->category,
            'description' => $brand->story,
            'countryOfOrigin' => $brand->origin,
            'url' => route('spirits.brand', $brand->slug),
            'additionalProperty' => $brand->abv ? [[
                '@type' => 'PropertyValue', 'name' => 'Alcohol by volume', 'value' => $brand->abv, 'unitText' => '%',
            ]] : null,
        ])];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function property(Fluent $property): array
    {
        if (! $property->verified) {
            return [];
        }

        return [array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateListing',
            'name' => $property->title,
            'description' => $property->summary,
            'url' => route('real-estate.show', $property->slug),
            'datePosted' => $property->listed_at,
            'offers' => $property->price ? [
                '@type' => 'Offer',
                'price' => $property->price,
                'priceCurrency' => 'NGN',
                'businessFunction' => $property->type === 'rent' ? 'http://purl.org/goodrelations/v1#LeaseOut' : 'http://purl.org/goodrelations/v1#Sell',
            ] : null,
            'about' => [
                '@type' => 'Place',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => $property->city, 'addressRegion' => $property->area, 'addressCountry' => 'NG'],
            ],
        ])];
    }
}

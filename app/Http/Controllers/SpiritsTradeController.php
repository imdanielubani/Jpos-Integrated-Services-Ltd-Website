<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\BrandRepository;
use App\Http\Requests\Spirits\DistributorRequest;
use App\Http\Requests\Spirits\QuoteRequest;
use App\Http\Requests\Spirits\TradeAccountRequest;
use App\Http\Requests\Spirits\TradeFormRequest;
use App\Leads\LeadIntake;
use App\Models\Lead;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Trade enquiries for the spirits division. Each form is saved to the
 * lead inbox and the visitor is shown their reference.
 */
final class SpiritsTradeController extends Controller
{
    public function __construct(
        private readonly BrandRepository $brands,
        private readonly LeadIntake $intake,
    ) {}

    public function quote(Request $request): View
    {
        $brands = $this->brands->all()->sortBy('sort_order')->values();
        $preselected = $brands->firstWhere('slug', $request->query('brand'))?->slug;

        return view('pages.spirits.trade.quote', [
            'seo' => $this->seo('Request a Trade Quote', 'Request trade pricing for the Jpos premium spirits portfolio for your hotel, restaurant, bar or store.', 'spirits.quote'),
            'brands' => $brands,
            'preselected' => $preselected ? [$preselected] : [],
            'outcome' => session('trade_outcome.quote'),
        ]);
    }

    public function storeQuote(QuoteRequest $request): RedirectResponse
    {
        $details = $request->details();
        $names = $this->brands->all()->whereIn('slug', $details['brands'])->pluck('name')->implode(', ');
        $lead = $this->intake->quote($details, route('spirits.quote'));

        return $this->outcome($lead, 'quote', 'spirits.quote', [
            'Business' => $details['business_name'],
            'Type' => TradeFormRequest::BUSINESS_TYPES[$details['business_type']],
            'Brands' => $names,
            'City' => $details['city'],
        ], "Hello Jpos Integrated, my quote reference is {$lead->reference} ({$details['business_name']}, {$details['city']}).");
    }

    public function distributor(): View
    {
        return view('pages.spirits.trade.distributor', [
            'seo' => $this->seo('Become a Distributor', 'Apply to distribute the Jpos premium spirits portfolio in your region of Nigeria.', 'spirits.distributor'),
            'outcome' => session('trade_outcome.distributor'),
        ]);
    }

    public function storeDistributor(DistributorRequest $request): RedirectResponse
    {
        $details = $request->details();
        $lead = $this->intake->distributor($details, route('spirits.distributor'));

        return $this->outcome($lead, 'distributor', 'spirits.distributor', [
            'Company' => $details['business_name'],
            'Regions' => $details['regions'],
            'City' => $details['city'],
        ], "Hello Jpos Integrated, my distribution application reference is {$lead->reference} ({$details['business_name']}).");
    }

    public function tradeAccount(): View
    {
        return view('pages.spirits.trade.account', [
            'seo' => $this->seo('Open a Trade Account', 'Open a Jpos trade account for regular spirits orders for your business.', 'spirits.trade'),
            'outcome' => session('trade_outcome.account'),
        ]);
    }

    public function storeTradeAccount(TradeAccountRequest $request): RedirectResponse
    {
        $details = $request->details();
        $lead = $this->intake->tradeAccount($details, route('spirits.trade'));

        return $this->outcome($lead, 'account', 'spirits.trade', [
            'Business' => $details['business_name'],
            'Type' => TradeFormRequest::BUSINESS_TYPES[$details['business_type']],
            'City' => $details['city'],
        ], "Hello Jpos Integrated, my trade account application reference is {$lead->reference} ({$details['business_name']}).");
    }

    /**
     * @param  array<string, string>  $summary
     */
    private function outcome(Lead $lead, string $form, string $route, array $summary, string $whatsapp): RedirectResponse
    {
        return to_route($route)
            ->with("trade_outcome.{$form}", ['reference' => $lead->reference, 'summary' => $summary, 'whatsapp' => $whatsapp])
            ->withFragment('form');
    }

    private function seo(string $title, string $description, string $route): Seo
    {
        return new Seo(title: $title, description: $description, canonical: route($route));
    }
}

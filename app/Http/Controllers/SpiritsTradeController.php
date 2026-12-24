<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\BrandRepository;
use App\Http\Requests\Spirits\DistributorRequest;
use App\Http\Requests\Spirits\QuoteRequest;
use App\Http\Requests\Spirits\TradeAccountRequest;
use App\Http\Requests\Spirits\TradeFormRequest;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Trade enquiries for the spirits division. Each form validates, then
 * redirects back to show an outcome that says plainly nothing was sent
 * while online enquiries are not switched on.
 */
final class SpiritsTradeController extends Controller
{
    public function __construct(private readonly BrandRepository $brands) {}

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

        return $this->outcome('quote', 'spirits.quote', [
            'Business' => $details['business_name'],
            'Type' => TradeFormRequest::BUSINESS_TYPES[$details['business_type']],
            'Brands' => $names,
            'City' => $details['city'],
        ], "Hello Jpos Integrated, I would like a trade quote for {$details['business_name']} ({$details['city']}) for: {$names}.");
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

        return $this->outcome('distributor', 'spirits.distributor', [
            'Company' => $details['business_name'],
            'Regions' => $details['regions'],
            'City' => $details['city'],
        ], "Hello Jpos Integrated, {$details['business_name']} would like to distribute your spirits portfolio in {$details['regions']}.");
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

        return $this->outcome('account', 'spirits.trade', [
            'Business' => $details['business_name'],
            'Type' => TradeFormRequest::BUSINESS_TYPES[$details['business_type']],
            'City' => $details['city'],
        ], "Hello Jpos Integrated, I would like to open a trade account for {$details['business_name']} in {$details['city']}.");
    }

    /**
     * @param  array<string, string>  $summary
     */
    private function outcome(string $form, string $route, array $summary, string $whatsapp): RedirectResponse
    {
        return to_route($route)
            ->with("trade_outcome.{$form}", ['summary' => $summary, 'whatsapp' => $whatsapp])
            ->withFragment('form');
    }

    private function seo(string $title, string $description, string $route): Seo
    {
        return new Seo(title: $title, description: $description, canonical: route($route));
    }
}

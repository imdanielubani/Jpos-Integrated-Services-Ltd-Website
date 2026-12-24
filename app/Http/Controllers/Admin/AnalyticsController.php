<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\Dashboard\Analytics;
use App\Admin\Dashboard\Period;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $period = Period::fromRequest($request);
        $analytics = new Analytics($period);
        $user = $request->user();

        return view('admin.analytics.index', [
            'period' => $period,
            'summary' => $analytics->summary($user),
            'statuses' => $analytics->byStatus($user),
            'categories' => $analytics->byCategory($user),
            'response' => $analytics->responseByDivision($user),
            'pages' => $analytics->sourcePages($user),
            'apartments' => $analytics->bookingsByApartment($user),
        ]);
    }
}

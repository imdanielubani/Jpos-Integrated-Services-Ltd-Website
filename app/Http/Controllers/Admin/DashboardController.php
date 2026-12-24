<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\Dashboard\DashboardStats;
use App\Admin\Dashboard\Period;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $period = Period::fromRequest($request);
        $stats = new DashboardStats($period);

        return view('admin.dashboard', [
            'period' => $period,
            'cards' => $stats->cards($user),
            'overTime' => $stats->enquiriesOverTime($user),
            'divisions' => $stats->byDivision($user),
            'recent' => $stats->recentLeads($user),
            'catalogue' => $stats->catalogue($user),
        ]);
    }
}

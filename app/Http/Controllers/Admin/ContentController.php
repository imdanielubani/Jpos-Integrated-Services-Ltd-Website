<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * The Content tab opens the first content page the administrator may use.
 */
final class ContentController extends Controller
{
    /** @var array<string, string> route => permission, in tab order */
    public const PAGES = [
        'admin.pages.index' => 'content.manage',
        'admin.posts.index' => 'insights.manage',
        'admin.faqs.index' => 'faqs.manage',
        'admin.testimonials.index' => 'testimonials.manage',
        'admin.legal.index' => 'legal.manage',
        'admin.navigation.index' => 'content.manage',
        'admin.banners.index' => 'branding.manage',
        'admin.branding.edit' => 'branding.manage',
        'admin.media.index' => 'media.manage',
    ];

    public function __invoke(Request $request): RedirectResponse
    {
        foreach (self::PAGES as $route => $permission) {
            if (Route::has($route) && $request->user()->can($permission)) {
                return to_route($route);
            }
        }

        abort(403);
    }
}

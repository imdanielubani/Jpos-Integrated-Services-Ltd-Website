{{-- Sub navigation for the Content tab. --}}
@php
    $labels = [
        'admin.pages.index' => 'Pages and homepage', 'admin.posts.index' => 'Insights', 'admin.faqs.index' => 'FAQs',
        'admin.testimonials.index' => 'Testimonials', 'admin.legal.index' => 'Legal pages', 'admin.navigation.index' => 'Navigation',
        'admin.banners.index' => 'Banners', 'admin.branding.edit' => 'Branding', 'admin.media.index' => 'Media library',
    ];
@endphp
@foreach (\App\Http\Controllers\Admin\ContentController::PAGES as $route => $permission)
    @if (Route::has($route) && auth()->user()->can($permission))
        @php $prefix = \Illuminate\Support\Str::beforeLast($route, '.'); @endphp
        <li><a href="{{ route($route) }}" class="subtab-link" @if (request()->routeIs($prefix.'.*')) aria-current="page" @endif>{{ $labels[$route] }}</a></li>
    @endif
@endforeach

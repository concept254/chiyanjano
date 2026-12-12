@php
    $name = $settings['site_name'] ?? config('app.name');
    $aboutLinks = [
        ['About us', route('about')], ['Our story', route('about', 'our-story')], ['Vision, mission and goals', route('about', 'vision-and-mission')],
        ['Our values', route('about', 'values')], ['Who we work with', route('about', 'who-we-work-with')], ['Our team', route('about', 'team')], ['FAQs', route('faqs')],
    ];
    $menu = [
        ['Home', route('home'), request()->routeIs('home'), []],
        ['About', route('about'), request()->routeIs('about', 'faqs'), $aboutLinks],
        ['Our Work', route('our-work'), request()->routeIs('our-work*'), $navFocus->map(fn ($i) => [$i->title, route('our-work.show', $i->slug)])->all()],
        ['Programmes', route('programmes'), request()->routeIs('programmes*'), []],
        ['Services', route('services'), request()->routeIs('services*'), $navServices->map(fn ($i) => [$i->title, route('services.show', $i->slug)])->all()],
        ...($hasProducts ? [['Products', route('products'), request()->routeIs('products*'), []]] : []),
        ['News', route('news'), request()->routeIs('news*'), []],
        ['Get Involved', route('get-involved'), request()->routeIs('get-involved'), []],
        ['Contact', route('contact'), request()->routeIs('contact'), []],
    ];
    // Section values arrive HTML-escaped; decode so they are not escaped twice.
    $pageTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES);
    $description = html_entity_decode(trim($__env->yieldContent('description')), ENT_QUOTES) ?: ($settings['about_short'] ?? null);
    $socials = array_filter(['Facebook' => $settings['facebook'] ?? null, 'Instagram' => $settings['instagram'] ?? null, 'TikTok' => $settings['tiktok'] ?? null, 'LinkedIn' => $settings['linkedin'] ?? null, 'X' => $settings['x_url'] ?? null]);
@endphp
<!doctype html>
<html lang="en">
<head>
    <x-head :title="$pageTitle !== '' ? $pageTitle.' | Chiyanjano' : $name" :description="$description" />
</head>
<body>
    <div id="progress" aria-hidden="true"></div>
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">Skip to content</a>

    <div class="bg-brand-900 text-xs text-brand-100">
        <div class="wrap flex flex-wrap items-center justify-between gap-x-4 py-1.5">
            <div class="flex items-center gap-4">
                <a href="{{ route('urgent-help') }}" class="inline-flex items-center gap-1.5 font-semibold text-amber-200 hover:text-white"><x-icon name="life-buoy" class="size-3.5" /> Get urgent help</a>
                @if (! empty($settings['phone']))<a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}" class="hidden items-center gap-1.5 hover:text-white sm:inline-flex"><x-icon name="phone" class="size-3.5" /> {{ $settings['phone'] }}</a>@endif
                @if (! empty($settings['email']))<a href="mailto:{{ $settings['email'] }}" class="hidden items-center gap-1.5 hover:text-white md:inline-flex"><x-icon name="mail" class="size-3.5" /> {{ $settings['email'] }}</a>@endif
            </div>
            <div class="flex items-center gap-4">
                @auth
                    @if (auth()->user()->isStaff())<a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 hover:text-white"><x-icon name="layout-dashboard" class="size-3.5" /> Dashboard</a>@endif
                    <a href="{{ route('account') }}" class="inline-flex items-center gap-1.5 hover:text-white"><x-icon name="user" class="size-3.5" /> My account</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="inline-flex cursor-pointer items-center gap-1.5 hover:text-white"><x-icon name="log-out" class="size-3.5" /> Sign out</button></form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 hover:text-white"><x-icon name="log-in" class="size-3.5" /> Log in</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 hover:text-white"><x-icon name="user-plus" class="size-3.5" /> Sign up</a>
                @endauth
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur">
        <div class="wrap flex items-center justify-between gap-3 py-2.5">
            <a href="{{ route('home') }}" class="shrink-0"><img src="{{ asset('brand/logo.svg') }}" alt="{{ $name }}" class="h-11 w-auto"></a>
            <nav class="hidden items-center xl:flex" aria-label="Main">
                @foreach ($menu as [$label, $url, $active, $children])
                    <div class="group relative">
                        <a href="{{ $url }}" @class(['nav-link !px-2', '!text-brand-800 bg-brand-50' => $active])>{{ $label }}@if ($children)<x-icon name="chevron-down" class="size-3" />@endif</a>
                        @if ($children)
                            <div class="invisible absolute left-0 top-full z-50 w-64 pt-1 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                                <div class="card p-2 shadow-lg">
                                    @foreach ($children as [$childLabel, $childUrl])<a href="{{ $childUrl }}" class="side-link">{{ $childLabel }}</a>@endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>
            <button type="button" class="btn-ghost btn-sm xl:hidden" data-toggle="mobile-menu" aria-expanded="false" aria-controls="mobile-menu"><x-icon name="menu" /> Menu</button>
        </div>
        <nav id="mobile-menu" class="hidden max-h-[75vh] overflow-y-auto border-t border-slate-100 xl:hidden" aria-label="Mobile">
            <div class="wrap py-3">
                @foreach ($menu as [$label, $url, $active, $children])
                    <a href="{{ $url }}" @class(['side-link font-semibold', 'bg-brand-50 !text-brand-800' => $active])>{{ $label }}</a>
                    @if ($children)
                        <div class="ml-4 border-l border-slate-100 pl-2">
                            @foreach ($children as [$childLabel, $childUrl])
                                @if ($childUrl !== $url)<a href="{{ $childUrl }}" class="side-link !py-1">{{ $childLabel }}</a>@endif
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>
        </nav>
    </header>

    <main id="main">@yield('content')</main>

    <footer class="bg-brand-900 text-sm text-brand-100">
        <div class="wrap grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1.2fr_1fr]">
            <div>
                <img src="{{ asset('brand/logo-white.svg') }}" alt="{{ $name }}" class="h-12 w-auto">
                <p class="mt-4 leading-6">{{ $settings['about_short'] ?? '' }}</p>
                @if ($socials)
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($socials as $label => $url)<a href="{{ $url }}" rel="noopener" target="_blank" class="rounded-md border border-white/20 px-2.5 py-1 text-xs hover:bg-white/10">{{ $label }}</a>@endforeach
                    </div>
                @endif
            </div>
            <div>
                <h3 class="!text-white">Explore</h3>
                <ul class="mt-3 space-y-1.5">
                    @foreach ([['About us', route('about')], ['Programmes', route('programmes')], ['Services', route('services')], ['News and updates', route('news')], ['FAQs', route('faqs')], ['Get involved', route('get-involved')], ['Contact us', route('contact')]] as [$label, $url])
                        <li><a href="{{ $url }}" class="inline-flex items-center gap-1.5 hover:text-white"><x-icon name="chevron-right" class="size-3" /> {{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="!text-white">Our work</h3>
                <ul class="mt-3 space-y-1.5">
                    @foreach ($navFocus as $item)
                        <li><a href="{{ route('our-work.show', $item->slug) }}" class="inline-flex items-center gap-1.5 hover:text-white"><x-icon :name="$item->icon" class="size-3.5" /> {{ $item->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="!text-white">Support</h3>
                <ul class="mt-3 space-y-1.5">
                    <li><a href="{{ route('urgent-help') }}" class="font-semibold text-amber-200 hover:text-white">Get urgent help</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white">Sign up</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Log in</a></li>
                    <li><a href="{{ route('safeguarding') }}" class="hover:text-white">Safeguarding</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy notice</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white">Terms of use</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="wrap flex flex-col gap-1 py-4 text-xs md:flex-row md:justify-between">
                <p>&copy; {{ date('Y') }} {{ $name }}, {{ $settings['country'] ?? 'Malawi' }}.</p>
                <p>{{ $settings['registration_note'] ?? '' }}</p>
            </div>
        </div>
    </footer>
</body>
</html>

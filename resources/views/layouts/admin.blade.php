@php
    $user = auth()->user();
    $content = fn (string $key) => [config("admin.resources.{$key}.label"), config("admin.resources.{$key}.icon"), route('admin.content.index', $key), request()->route('resource') === $key];
    $groups = [
        'Overview' => [['Dashboard', 'layout-dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')]],
        'People' => [
            ['Sign-up approvals', 'user-check', route('admin.signups'), request()->routeIs('admin.signups')],
            ['Users', 'users', route('admin.users.index'), request()->routeIs('admin.users.*')],
            ['Subscribers', 'bell-ring', route('admin.subscribers.index'), request()->routeIs('admin.subscribers.*')],
        ],
        'Enquiries' => [
            ['Service requests', 'clipboard-list', route('admin.requests.index'), request()->routeIs('admin.requests.*')],
            ['Messages', 'inbox', route('admin.messages.index'), request()->routeIs('admin.messages.*')],
        ],
        'Website' => array_map($content, ['main-pages', 'slides', 'pages', 'posts', 'faqs', 'team', 'branches']),
        'Offering' => array_map($content, ['focus-areas', 'programmes', 'services', 'products', 'helplines']),
    ];
    if ($user->isSuperAdmin()) {
        $groups['System'] = [
            ['Settings', 'settings', route('admin.settings'), request()->routeIs('admin.settings')],
            ['Activity logs', 'scroll-text', route('admin.logs'), request()->routeIs('admin.logs')],
        ];
    }
@endphp
<!doctype html>
<html lang="en">
<head>
    <x-head :title="html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES).' | Chiyanjano Admin'" />
    <meta name="robots" content="noindex">
</head>
<body class="!bg-slate-50">
    <div id="progress" aria-hidden="true"></div>
    <div class="lg:grid lg:min-h-screen lg:grid-cols-[15.5rem_minmax(0,1fr)]">
        <aside class="border-r border-slate-200 bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                <a href="{{ route('admin.dashboard') }}"><img src="{{ asset('brand/logo.svg') }}" alt="Chiyanjano" class="h-10"></a>
                <button type="button" class="btn-ghost btn-sm lg:hidden" data-toggle="admin-menu" aria-expanded="false"><x-icon name="menu" /></button>
            </div>
            <nav id="admin-menu" class="hidden space-y-4 p-3 lg:block" aria-label="Admin">
                @foreach ($groups as $group => $links)
                    <div>
                        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-widest text-slate-400">{{ $group }}</p>
                        @foreach ($links as [$label, $icon, $url, $active])
                            <a href="{{ $url }}" @class(['side-link !py-1.5', 'bg-brand-50 font-semibold !text-brand-800' => $active])><x-icon :name="$icon" class="size-4" /> {{ $label }}</a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </aside>
        <div class="min-w-0">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-5 py-3">
                <h1 class="!text-xl">@yield('title')</h1>
                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden sm:inline">{{ $user->name }} <span class="badge">{{ \App\Models\User::ROLES[$user->role] }}</span></span>
                    <a href="{{ route('home') }}" class="btn-ghost btn-sm"><x-icon name="external-link" class="size-3.5" /> View site</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn-ghost btn-sm"><x-icon name="log-out" class="size-3.5" /> Sign out</button></form>
                </div>
            </header>
            <div class="p-5"><x-flash />@yield('content')</div>
        </div>
    </div>
</body>
</html>

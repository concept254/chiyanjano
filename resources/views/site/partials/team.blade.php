<div>
    <h2>Our team</h2>
    @if ($team->isNotEmpty())
        <div class="mt-4 grid gap-5 sm:grid-cols-2 md:grid-cols-3">
            @foreach ($team as $member)
                <div class="card overflow-hidden">
                    <x-img :src="$member->image" :alt="$member->name" class="aspect-square" />
                    <div class="p-4"><h3>{{ $member->name }}</h3><p class="text-xs font-semibold text-leaf-700">{{ $member->position }}</p><p class="mt-2 text-sm leading-6">{{ $member->bio }}</p></div>
                </div>
            @endforeach
        </div>
    @else
        <p class="mt-2">Chiyanjano is building its team structure. These are the groups that carry the work.</p>
        <ul class="mt-4 grid gap-3 sm:grid-cols-3">
            @foreach ([['landmark', 'Board', 'Governance, policies and accountability.'], ['clipboard-list', 'Management', 'Planning, coordination and day-to-day decisions.'], ['hand-helping', 'Volunteers', 'People who give time and skills to programmes and outreach.']] as [$icon, $title, $text])
                <li class="card p-5"><span class="icon-badge"><x-icon :name="$icon" /></span><h3 class="mt-3">{{ $title }}</h3><p class="text-sm leading-6">{{ $text }}</p></li>
            @endforeach
        </ul>
        <a href="{{ route('get-involved') }}" class="btn-ghost btn-sm mt-4">Volunteer with us</a>
    @endif
</div>

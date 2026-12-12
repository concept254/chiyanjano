<div>
    <h2>Who we work with</h2>
    <p class="mt-2">We seek to work alongside people and organisations who share an interest in mental wellness and social wellbeing.</p>
    <ul class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3">
        @foreach ([['sprout', 'Young people'], ['house', 'Families'], ['school', 'Schools and universities'], ['users', 'Community groups'], ['hand-heart', 'Mental health and social service professionals'], ['rocket', 'Youth organisations'], ['briefcase', 'Businesses'], ['landmark', 'Public institutions'], ['heart-handshake', 'Donors and partners']] as [$icon, $label])
            <li class="card flex flex-col items-center gap-2 p-4 text-center"><span class="icon-badge !bg-leaf-50 !text-leaf-700"><x-icon :name="$icon" /></span><span class="text-sm font-semibold leading-5 text-brand-800">{{ $label }}</span></li>
        @endforeach
    </ul>
</div>

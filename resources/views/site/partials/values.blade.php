<div>
    <h2>Our values and ways of working</h2>
    <ul class="mt-4 grid gap-3 sm:grid-cols-2">
        @foreach ([
            ['hand-heart', 'Respect and dignity', 'Treating every person with care and without judgement.'],
            ['ear', 'Compassion', 'Listening and responding with empathy.'],
            ['users', 'Inclusion', 'Welcoming people from different backgrounds and experiences.'],
            ['lock', 'Confidentiality and trust', 'Handling personal information carefully and respecting privacy.'],
            ['shield-check', 'Integrity and accountability', 'Being honest, responsible and transparent in our work.'],
            ['handshake', 'Collaboration', 'Working with communities, partners, volunteers and professionals.'],
            ['refresh-cw', 'Learning and growth', 'Improving our work through feedback, reflection and training.'],
        ] as [$icon, $title, $text])
            <li class="card flex gap-4 p-5"><span class="icon-badge"><x-icon :name="$icon" /></span><div><h3>{{ $title }}</h3><p class="text-sm leading-6">{{ $text }}</p></div></li>
        @endforeach
    </ul>
</div>
